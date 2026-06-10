<?php
// students.php - Full CRUD for Students

function handleStudents($method, $id) {
    $conn = getConnection();

    switch ($method) {
        case 'GET':
            getStudents($conn, $id);
            break;
        case 'POST':
            createStudent($conn);
            break;
        case 'PUT':
            updateStudent($conn, $id);
            break;
        case 'DELETE':
            deleteStudent($conn, $id);
            break;
        default:
            http_response_code(405);
            echo json_encode(["success" => false, "message" => "Method not allowed"]);
            break;
    }

    $conn->close();
}

// =====================
// READ - GET all or one
// =====================
function getStudents($conn, $id) {
    if ($id) {
        // GET single student by ID
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Student not found"]);
            return;
        }

        $student = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => $student
        ]);
        $stmt->close();
    } else {
        // GET all students
        $result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "count" => count($students),
            "data" => $students
        ]);
    }
}

// =====================
// CREATE - POST
// =====================
function createStudent($conn) {
    $input = json_decode(file_get_contents("php://input"), true);

    // Validate required fields
    if (empty($input['name']) || empty($input['email']) || empty($input['course']) || empty($input['year_level'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "All fields are required: name, email, course, year_level"]);
        return;
    }

    $name       = trim($input['name']);
    $email      = trim($input['email']);
    $course     = trim($input['course']);
    $year_level = (int)$input['year_level'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid email format"]);
        return;
    }

    // Check for duplicate email
    $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "Email already exists"]);
        $check->close();
        return;
    }
    $check->close();

    // Insert new student
    $stmt = $conn->prepare("INSERT INTO students (name, email, course, year_level) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $course, $year_level);

    if ($stmt->execute()) {
        $newId = $conn->insert_id;
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "Student created successfully",
            "data" => [
                "id"         => $newId,
                "name"       => $name,
                "email"      => $email,
                "course"     => $course,
                "year_level" => $year_level
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Failed to create student: " . $conn->error]);
    }

    $stmt->close();
}

// =====================
// UPDATE - PUT
// =====================
function updateStudent($conn, $id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Student ID is required for update"]);
        return;
    }

    // Check if student exists
    $check = $conn->prepare("SELECT id FROM students WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Student not found"]);
        $check->close();
        return;
    }
    $check->close();

    $input = json_decode(file_get_contents("php://input"), true);

    if (empty($input['name']) || empty($input['email']) || empty($input['course']) || empty($input['year_level'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "All fields are required: name, email, course, year_level"]);
        return;
    }

    $name       = trim($input['name']);
    $email      = trim($input['email']);
    $course     = trim($input['course']);
    $year_level = (int)$input['year_level'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid email format"]);
        return;
    }

    // Check duplicate email (excluding current student)
    $checkEmail = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
    $checkEmail->bind_param("si", $email, $id);
    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "Email already used by another student"]);
        $checkEmail->close();
        return;
    }
    $checkEmail->close();

    // Update student
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?, year_level=? WHERE id=?");
    $stmt->bind_param("sssii", $name, $email, $course, $year_level, $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Student updated successfully",
            "data" => [
                "id"         => (int)$id,
                "name"       => $name,
                "email"      => $email,
                "course"     => $course,
                "year_level" => $year_level
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Failed to update student: " . $conn->error]);
    }

    $stmt->close();
}

// =====================
// DELETE - DELETE
// =====================
function deleteStudent($conn, $id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Student ID is required for delete"]);
        return;
    }

    // Check if student exists
    $check = $conn->prepare("SELECT id, name FROM students WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Student not found"]);
        $check->close();
        return;
    }

    $student = $result->fetch_assoc();
    $check->close();

    // Delete student
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Student '{$student['name']}' deleted successfully"
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Failed to delete student: " . $conn->error]);
    }

    $stmt->close();
}
?>
