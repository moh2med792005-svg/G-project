<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Candidate Profile - AI JobHub</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors ul {
            margin: 0;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Candidate Profile</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('candidate.profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                value="{{ old('full_name', $profile?->full_name) }}"
                required
            >
        </div>


        <div class="form-group">
            <label>Age</label>

            <input
                type="number"
                name="age"
                value="{{ old('age', $profile?->age) }}"
                min="16"
                max="100"
            >
        </div>


        <div class="form-group">
            <label>Job Title</label>

            <input
                type="text"
                name="job_title"
                value="{{ old('job_title', $profile?->job_title) }}"
                placeholder="Example: Laravel Developer"
            >
        </div>


        <div class="form-group">
            <label>Profile Description</label>

            <textarea
                name="profile_description"
                rows="5"
                placeholder="Tell us about yourself..."
            >{{ old('profile_description', $profile?->profile_description) }}</textarea>
        </div>


        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                value="{{ auth()->user()->email }}"
                disabled
            >
        </div>


        <div class="form-group">
            <label>Phone Number</label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone', $profile?->phone) }}"
            >
        </div>


        <div class="form-group">
            <label>Skills</label>

            <textarea
                name="skills"
                rows="4"
                placeholder="PHP, Laravel, MySQL, JavaScript..."
            >{{ old('skills', $profile?->skills) }}</textarea>
        </div>


        <div class="form-group">
            <label>Profile Image</label>

            <input
                type="file"
                name="profile_image"
                accept="image/*"
            >
        </div>


        <div class="form-group">
            <label>Resume / CV</label>

            <input
                type="file"
                name="resume"
                accept=".pdf,.doc,.docx"
            >
        </div>


        <button type="submit">
            Save Profile
        </button>

    </form>

</div>

</body>

</html>