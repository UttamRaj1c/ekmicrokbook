<!DOCTYPE html>
<html>
<head>
    <title>Meeting</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2><?= $meeting['heading'] ?></h2>

<h3>Meeting Details</h3>
<table>
    <tbody>
        <?php foreach ($details as $detail): ?>
        <tr>
            <td><?= esc($detail['zd_variable']) ?></td>
            <td><?= nl2br($detail['details']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<div style="margin-top: 50px;">
    <h3>Presense Of Meeting</h3>

   <?php foreach ($presense as $presense): ?>
        <?= nl2br($presense['details']) ?>
        <?php endforeach; ?> 
</div>

</body>
</html>
