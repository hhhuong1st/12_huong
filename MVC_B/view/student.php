<!DOCTYPE html>
<html>
<head>
    <title>text mvc</title>
</head>
<body>
    <table border="1">
        <tr>
            <td class="canhphai">Mã số</td>
            <td class="chudam"><?php echo $student->getID(); ?></td>
        </tr>
        <tr>
            <td class="canhphai">Họ và tên</td>
            <td><?php echo $student->getName(); ?></td>
        </tr>
        <tr>
            <td class="canhphai">Ngày sinh</td>
            <td><?php echo $student->getBirthday(); ?></td>
        </tr>
        <tr>
            <td class="canhphai">Giới tính</td>
            <td><?php echo $student->getGender(); ?></td>
        </tr>
        <tr>
            <td class="canhphai">Địa chỉ</td>
            <td><?php echo $student->getAddress(); ?></td>
        </tr>
    </table>
</body>
</html>
