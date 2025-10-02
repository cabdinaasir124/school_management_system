<?php
header('Content-Type: application/json');
include '../../config/conn.php'; // DB connection

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {

    // ===============================
    // FETCH ALL STUDENTS
    // ===============================
    case 'fetch':
        $stmt = $conn->prepare("SELECT * FROM students ORDER BY id ASC");
        $stmt->execute();
        $result = $stmt->get_result();
        $students = [];
        while($row = $result->fetch_assoc()){
            $students[] = $row;
        }
        echo json_encode(['status'=>'success','data'=>$students]);
        break;

    // ===============================
    // FETCH SINGLE STUDENT
    // ===============================
    case 'fetch_single':
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if($res){
            echo json_encode(['status'=>'success','data'=>$res]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Student not found']);
        }
        break;

    // ===============================
    // ADD STUDENT
    // ===============================
    case 'add':
        $full_name      = $_POST['studentName'] ?? '';
        $class          = $_POST['class'] ?? '';
        $roll_no        = $_POST['roll_no'] ?? '';
        $dob            = $_POST['dob'] ?? null;
        $gender         = $_POST['gender'] ?? '';
        $email          = $_POST['email'] ?? '';
        $phone          = $_POST['phone'] ?? '';
        $address        = $_POST['address'] ?? '';
        $guardian_name  = $_POST['guardian_name'] ?? '';
        $guardian_phone = $_POST['guardian_phone'] ?? '';
        $admission_date = $_POST['admission_date'] ?? null;
        $national_id    = $_POST['national_id'] ?? '';
        $status         = $_POST['status'] ?? 'Active';
        $username       = $email;
        $password       = hashPassword($_POST['password'] ?? '1234');

        $photo_name = null;
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo_name = 'student_'.time().'.'.$ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../../uploads/students/'.$photo_name);
        }

        $stmt = $conn->prepare("INSERT INTO students 
            (full_name,class,roll_no,dob,gender,email,phone,address,guardian_name,guardian_phone,admission_date,national_id,status,username,password,photo) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param(
            "ssssssssssssssss",
            $full_name, $class, $roll_no, $dob, $gender, $email, $phone, $address, 
            $guardian_name, $guardian_phone, $admission_date, $national_id, $status, $username, $password, $photo_name
        );

        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Student added successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to add student']);
        }
        break;

    // ===============================
    // UPDATE STUDENT
    // ===============================
    case 'edit':
        $id             = intval($_POST['id']);
        $full_name      = $_POST['studentName'] ?? '';
        $class          = $_POST['class'] ?? '';
        $roll_no        = $_POST['roll_no'] ?? '';
        $dob            = $_POST['dob'] ?? null;
        $gender         = $_POST['gender'] ?? '';
        $email          = $_POST['email'] ?? '';
        $phone          = $_POST['phone'] ?? '';
        $address        = $_POST['address'] ?? '';
        $guardian_name  = $_POST['guardian_name'] ?? '';
        $guardian_phone = $_POST['guardian_phone'] ?? '';
        $admission_date = $_POST['admission_date'] ?? null;
        $national_id    = $_POST['national_id'] ?? '';
        $status         = $_POST['status'] ?? 'Active';
        $username       = $email;
        $password       = isset($_POST['password']) ? hashPassword($_POST['password']) : null;

        $photo_name = null;
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo_name = 'student_'.time().'.'.$ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../../uploads/students/'.$photo_name);
        }

        $sql = "UPDATE students SET full_name=?, class=?, roll_no=?, dob=?, gender=?, email=?, phone=?, address=?, guardian_name=?, guardian_phone=?, admission_date=?, national_id=?, status=?, username=?";
        $params = [$full_name,$class,$roll_no,$dob,$gender,$email,$phone,$address,$guardian_name,$guardian_phone,$admission_date,$national_id,$status,$username];

        if($password) { $sql .= ", password=?"; $params[]=$password; }
        if($photo_name) { $sql .= ", photo=?"; $params[]=$photo_name; }

        $sql .= " WHERE id=?";
        $params[] = $id;

        $stmt = $conn->prepare($sql);
        $types = str_repeat('s', count($params)-1).'i';
        $stmt->bind_param($types,...$params);

        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Student updated successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update student']);
        }
        break;

    // ===============================
    // FETCH CLASSES
    // ===============================
    case 'fetch_classes':
        $result = $conn->query("SELECT id, name FROM classes ORDER BY name ASC");
        if(!$result){ echo json_encode(['status'=>'error','message'=>$conn->error]); exit; }
        $classes = [];
        while($row = $result->fetch_assoc()){ $classes[] = $row; }
        echo json_encode(['status'=>'success','data'=>$classes]);
        break;

    // ===============================
    // NEXT ROLL NO
    // ===============================
    case 'next_roll_no':
        $class = $_POST['class'] ?? '';
        if(!$class){ echo json_encode(['status'=>'error','message'=>'Class not specified']); exit; }

        $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING_INDEX(roll_no,'-',-1) AS UNSIGNED)) AS max_roll FROM students WHERE class=?");
        $stmt->bind_param("s",$class);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $nextNum = ($res['max_roll'] ?? 0) + 1;
        $nextRoll = 'STD-'.str_pad($nextNum,3,'0',STR_PAD_LEFT);
        echo json_encode(['status'=>'success','next_roll'=>$nextRoll]);
        break;

    // ===============================
    // DELETE STUDENT
    // ===============================
    case 'delete':
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i",$id);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Student deleted successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to delete student']);
        }
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
        break;
}

$conn->close();
?>
