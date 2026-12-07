
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4 class="mb-0">{{ $pageTitle }}</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('employees.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">
                                        First Name
                                    </label>
                                    <input type="text"
                                           name="firstName"
                                           id="firstName"
                                           class="form-control"
                                           value="{{ old('firstName') }}">
                                    @error('firstName')
                                        <div class="text-danger">
                                            <small>{{ $message }}</small>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">
                                        Last Name
                                    </label>
                                    <input type="text"
                                           name="lastName"
                                           id="lastName"
                                           class="form-control"
                                           value="{{ old('lastName') }}">
                                    @error('lastName')
                                        <div class="text-danger">
                                            <small>{{ $message }}</small>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="email" class="form-label">
                                        Email
                                    </label>
                                    <input type="email"
                                           name="email"
                                           id="email"
                                           class="form-control"
                                           value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-danger">
                                            <small>{{ $message }}</small>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="age" class="form-label">
                                        Age
                                    </label>
                                    <input type="number"
                                           name="age"
                                           id="age"
                                           class="form-control"
                                           value="{{ old('age') }}">
                                    @error('age')
                                        <div class="text-danger">
                                            <small>{{ $message }}</small>
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="position" class="form-label">
                                        Position
                                    </label>

                                    <select name="position"
                                            id="position"
                                            class="form-select">
                                        <option value="">-- Select Position --</option>

                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}"
                                                {{ old('position') == $position->id ? 'selected' : '' }}>
                                                {{ $position->code }} - {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('position')
                                        <div class="text-danger">
                                            <small>{{ $message }}</small>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('employees.index') }}"
                                   class="btn btn-secondary">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Save Employee
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
