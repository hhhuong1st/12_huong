<!DOCTYPE html>
<html>
<head>
    <title>text mvc</title>
</head>
<body>
    <table>
        <tr>
            <th>Mã số</th>
            <th>Họ và tên</th>
            <th>Ngày sinh</th>
            <th>Địa chỉ</th>
        </tr>

        <?php foreach ($students as $id => $student) { ?>
            <tr>
                <td>
                    <a href="index.php?id=<?php echo $student->getID(); ?>">
                        <?php echo $student->getID(); ?>
                    </a>
                </td>
                <td><?php echo $student->getName(); ?></td>
                <td><?php echo $student->getBirthday(); ?></td>
                <td><?php echo $student->getAddress(); ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
