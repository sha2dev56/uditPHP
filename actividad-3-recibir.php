<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            font-family: 'Segoe UI', sans-serif;
        }

        table {
            width: 100%;
            border: 2px solid white;
            border-collapse: separate;
        }
        td {
            padding: 10px 8px;
            vertical-align: top;
            color: black;
        }

        td:first-child {
            width: 10px;
            background-color: white;
            text-align: right;
        }

        td:nth-child(2) {
            width: auto;
            background-color: grey;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td>Cliente:</td>
            <td><?php echo $_REQUEST['nombre'] . " &lt;" . $_REQUEST['email'] . "&gt;<br>"; ?></td>
        </tr>
        <tr>
            <td>Asunto: </td>
            <td><?php echo "{$_REQUEST['asunto']}"; ?></td>
        </tr>
        <tr>
            <td>Mensaje:</td>
            <td><?php echo "{$_REQUEST['comentarios']}"; ?></td>
        </tr>
    </table>
</body>
</html>