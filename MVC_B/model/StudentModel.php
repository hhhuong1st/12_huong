<?php
require_once 'Student.php';
class StudentModel {

    public function getStudentList() {
        $students = [
            "01" => new Student("01", "Nguyễn Thành Vinh", "15-06-2003", "Nam", "Vĩnh Long"),
            "02" => new Student("02", "Hồ Văn Bình", "16-06-2003", "Nam", "Trà Vinh"),
            "03" => new Student("03", "Trần Thanh Hằng", "17-06-2003", "Nữ", "Hồ Chí Minh"),
            "04" => new Student("04", "Lê Văn Minh", "18-06-2003", "Nam", "Cần Thơ")
        ];

        return $students;
    }

    public function getStudent($id) {
        $allStudents = $this->getStudentList();
        return $allStudents[$id];
    }
}
?>