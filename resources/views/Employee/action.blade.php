<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <a href="{{ route('employee.edit', $id) }}" class="btn btn-primary">Edit</a>
    <form action="{{ route('employee.delete', $id) }}" method="post">
        @csrf
        @method('Delete')
        <button class="btn btn-danger" onclick="return confirm('Are you sure')">
            Delete
        </button>
</body>

</html>
