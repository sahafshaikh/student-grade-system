<?php
require_once 'config/database.php';
require_once 'config/redis.php';

class StudentGradeSystem {
    private $conn;
    private $cache;
    
    public function __construct() {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
            $this->cache = new RedisCache();
        } catch (Exception $e) {
            throw new Exception("Failed to initialize system: " . $e->getMessage());
        }
    }
    
    public function getStudentGrades($studentId) {
        $startTime = microtime(true);
        $cacheKey = "student_grades_" . $studentId;
        
        // Validate input
        if (empty($studentId)) {
            return ['error' => 'Student ID is required'];
        }
        
        // Try cache first
        $cachedData = $this->cache->get($cacheKey);
        if ($cachedData !== false) {
            $executionTime = microtime(true) - $startTime;
            $this->logQuery('student_lookup', $executionTime, true, $studentId);
            return $cachedData;
        }
        
        try {
            // First check if student exists
            $checkStudent = "SELECT student_id, name, email FROM students WHERE student_id = :student_id";
            $stmt = $this->conn->prepare($checkStudent);
            $stmt->bindParam(':student_id', $studentId, PDO::PARAM_STR);
            $stmt->execute();
            
            $studentInfo = $stmt->fetch();
            
            if (!$studentInfo) {
                $executionTime = microtime(true) - $startTime;
                $this->logQuery('student_lookup', $executionTime, false, $studentId);
                return ['error' => 'Student not found'];
            }
            
            // Get student grades
            $query = "
                SELECT 
                    g.subject_code,
                    sub.subject_name,
                    sub.credits,
                    g.marks,
                    g.grade,
                    g.semester,
                    g.academic_year
                FROM grades g
                LEFT JOIN subjects sub ON g.subject_code = sub.subject_code
                WHERE g.student_id = :student_id
                ORDER BY g.subject_code
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':student_id', $studentId, PDO::PARAM_STR);
            $stmt->execute();
            
            $grades = $stmt->fetchAll();
            
            // Process results
            $studentData = [
                'student_id' => $studentInfo['student_id'],
                'name' => $studentInfo['name'],
                'email' => $studentInfo['email'],
                'subjects' => [],
                'gpa' => 0,
                'total_credits' => 0,
                'total_grade_points' => 0
            ];
            
            foreach ($grades as $grade) {
                $gradePoint = $this->getGradePoint($grade['grade']);
                $studentData['subjects'][] = [
                    'subject_code' => $grade['subject_code'],
                    'subject_name' => $grade['subject_name'],
                    'credits' => $grade['credits'],
                    'marks' => $grade['marks'],
                    'grade' => $grade['grade'],
                    'semester' => $grade['semester'],
                    'academic_year' => $grade['academic_year']
                ];
                
                $studentData['total_credits'] += $grade['credits'];
                $studentData['total_grade_points'] += ($gradePoint * $grade['credits']);
            }
            
            // Calculate GPA
            if ($studentData['total_credits'] > 0) {
                $studentData['gpa'] = round($studentData['total_grade_points'] / $studentData['total_credits'], 2);
            }
            
            // Cache the result
            $this->cache->set($cacheKey, $studentData, 1800); // 30 minutes
            
            $executionTime = microtime(true) - $startTime;
            $this->logQuery('student_lookup', $executionTime, false, $studentId);
            
            return $studentData;
            
        } catch (PDOException $e) {
            error_log("Database error in getStudentGrades: " . $e->getMessage());
            return ['error' => 'Database error occurred. Please try again.'];
        } catch (Exception $e) {
            error_log("General error in getStudentGrades: " . $e->getMessage());
            return ['error' => 'An error occurred while retrieving student data.'];
        }
    }
    
    private function getGradePoint($grade) {
        $gradePoints = [
            'A+' => 4.0, 'A' => 4.0, 'A-' => 3.7,
            'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7,
            'C+' => 2.3, 'C' => 2.0, 'C-' => 1.7,
            'D+' => 1.3, 'D' => 1.0, 'F' => 0.0
        ];
        
        return isset($gradePoints[$grade]) ? $gradePoints[$grade] : 0.0;
    }
    
    public function uploadCSV($filePath) {
        $startTime = microtime(true);
        $results = [
            'success' => 0,
            'errors' => [],
            'duplicates' => 0,
            'total_processed' => 0
        ];
        
        if (!file_exists($filePath)) {
            return ['error' => 'File not found'];
        }
        
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ['error' => 'Cannot open file'];
        }
        
        // Skip header row
        $header = fgetcsv($handle);
        
        $this->conn->beginTransaction();
        
        try {
            while (($data = fgetcsv($handle)) !== FALSE) {
                $results['total_processed']++;
                
                if (count($data) < 7) {
                    $results['errors'][] = "Row {$results['total_processed']}: Insufficient data";
                    continue;
                }
                
                $studentId = trim($data[0]);
                $name = trim($data[1]);
                $email = trim($data[2]);
                $subjectCode = trim($data[3]);
                $marks = floatval($data[4]);
                $semester = trim($data[5]);
                $academicYear = trim($data[6]);
                
                // Validate data
                if (empty($studentId) || empty($name) || empty($subjectCode)) {
                    $results['errors'][] = "Row {$results['total_processed']}: Missing required fields";
                    continue;
                }
                
                if ($marks < 0 || $marks > 100) {
                    $results['errors'][] = "Row {$results['total_processed']}: Invalid marks ($marks)";
                    continue;
                }
                
                $grade = $this->calculateGrade($marks);
                
                // Insert/Update student
                $this->insertOrUpdateStudent($studentId, $name, $email);
                
                // Insert grade (check for duplicates)
                if ($this->insertGrade($studentId, $subjectCode, $marks, $grade, $semester, $academicYear)) {
                    $results['success']++;
                    // Clear cache for this student
                    $this->cache->delete("student_grades_" . $studentId);
                } else {
                    $results['duplicates']++;
                }
            }
            
            $this->conn->commit();
            fclose($handle);
            
            $executionTime = microtime(true) - $startTime;
            $this->logQuery('csv_upload', $executionTime, false, null);
            
            return $results;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            fclose($handle);
            return ['error' => 'Upload failed: ' . $e->getMessage()];
        }
    }
    
    private function insertOrUpdateStudent($studentId, $name, $email) {
        $query = "INSERT INTO students (student_id, name, email) VALUES (:student_id, :name, :email)
                  ON DUPLICATE KEY UPDATE name = :name, email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        
        return $stmt->execute();
    }
    
    private function insertGrade($studentId, $subjectCode, $marks, $grade, $semester, $academicYear) {
        $query = "INSERT INTO grades (student_id, subject_code, marks, grade, semester, academic_year) 
                  VALUES (:student_id, :subject_code, :marks, :grade, :semester, :academic_year)";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':student_id', $studentId);
            $stmt->bindParam(':subject_code', $subjectCode);
            $stmt->bindParam(':marks', $marks);
            $stmt->bindParam(':grade', $grade);
            $stmt->bindParam(':semester', $semester);
            $stmt->bindParam(':academic_year', $academicYear);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                return false;
            }
            throw $e;
        }
    }
    
    private function calculateGrade($marks) {
        if ($marks >= 97) return 'A+';
        if ($marks >= 93) return 'A';
        if ($marks >= 90) return 'A-';
        if ($marks >= 87) return 'B+';
        if ($marks >= 83) return 'B';
        if ($marks >= 80) return 'B-';
        if ($marks >= 77) return 'C+';
        if ($marks >= 73) return 'C';
        if ($marks >= 70) return 'C-';
        if ($marks >= 67) return 'D+';
        if ($marks >= 60) return 'D';
        return 'F';
    }
    
    private function logQuery($queryType, $executionTime, $cacheHit, $studentId = null) {
        try {
            $query = "INSERT INTO query_logs (query_type, execution_time, cache_hit, student_id) 
                      VALUES (:query_type, :execution_time, :cache_hit, :student_id)";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':query_type', $queryType);
            $stmt->bindParam(':execution_time', $executionTime);
            $stmt->bindParam(':cache_hit', $cacheHit, PDO::PARAM_BOOL);
            $stmt->bindParam(':student_id', $studentId);
            
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Failed to log query: " . $e->getMessage());
        }
    }
    
    public function getQueryStats() {
        try {
            $query = "
                SELECT 
                    query_type,
                    COUNT(*) as total_queries,
                    AVG(execution_time) as avg_execution_time,
                    SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_hits,
                    SUM(CASE WHEN cache_hit = 0 THEN 1 ELSE 0 END) as db_hits
                FROM query_logs 
                WHERE query_timestamp >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                GROUP BY query_type
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getRecentQueries($limit = 10) {
        try {
            $query = "
                SELECT 
                    query_type,
                    execution_time,
                    cache_hit,
                    student_id,
                    query_timestamp
                FROM query_logs 
                ORDER BY query_timestamp DESC 
                LIMIT :limit
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function debugStudentExists($studentId) {
        try {
            $query = "SELECT student_id, name FROM students WHERE student_id = :student_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':student_id', $studentId);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
