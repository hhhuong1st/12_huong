<?php
require_once 'model/StudentModel.php';
class Controller {
    //thuộc tính
    private $modelStudent;

    //phương thức
    public function __construct(){
        $this->modelStudent = new StudentModel();
    }

    public function invoke(){
        if ( !isset($_GET['id'])) {
            $students = $this->modelStudent->getStudentList();
            require_once 'view/student_list.php';
        } else {
            $student = $this->modelStudent->getStudent($_GET['id']);
            require_once 'view/student.php';
        }
    }
}
?>