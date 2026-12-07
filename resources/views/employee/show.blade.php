
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a href="{{ route('employees.index') }}" class="navbar-brand">
                Data Master
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-white">
                <h4 class="mb-0">Employee Detail</h4>
            </div>

            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>First Name</th>
                        <td>{{ $employee->firstname }}</td>
                    </tr>
                    <tr>
                        <th>Last Name</th>
                        <td>{{ $employee->lastname }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>Age</th>
                        <td>{{ $employee->age }}</td>
                    </tr>
                    <tr>
                        <th>Position</th>
                        <td>{{ $employee->position_name }}</td>
                    </tr>
                </table>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Back to Employee List
                </a>
            </div>
        </div>
    </div>

</body>
</html>
