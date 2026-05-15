<!DOCTYPE html>
<html>
<head>
    <title>Job Portal</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
            font-family:Arial;
        }

        .hero{
            background:linear-gradient(to right,#0d6efd,#3c8ce7);
            color:white;
            padding:80px 0;
            border-radius:0 0 30px 30px;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .search-box{
            background:white;
            padding:25px;
            border-radius:15px;
            margin-top:-40px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        .job-card{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .job-card:hover{
            transform:translateY(-5px);
        }

        .footer{
            background:#212529;
            color:white;
            padding:20px;
            margin-top:60px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            JobPortal
        </a>

        <a href="/jobs/create" class="btn btn-light">
            Add Job
        </a>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">

        <h1>Find Your Dream Job</h1>

        <p>
            Search jobs from top companies
        </p>

    </div>
</section>

<div class="container">

    <div class="search-box">

        <div class="row g-3">

            <div class="col-md-5">
                <input type="text" class="form-control" placeholder="Job title">
            </div>

            <div class="col-md-5">
                <input type="text" class="form-control" placeholder="Location">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">

        <h2>Latest Jobs</h2>

        <a href="/jobs/create" class="btn btn-success">
            Post Job
        </a>

    </div>

    <div class="row">

        @foreach($jobs as $job)

        <div class="col-md-4 mb-4">

            <div class="card job-card h-100">

                <div class="card-body">

                    <h4>{{ $job->title }}</h4>

                    <h6 class="text-muted">
                        {{ $job->company }}
                    </h6>

                    <p class="mt-3">
                        📍 {{ $job->location }}
                    </p>

                    <p>
                        💰 {{ $job->salary }}
                    </p>

                    <p>
                        {{ $job->description }}
                    </p>

                </div>

                <div class="card-footer bg-white border-0">

                    <a href="{{ route('jobs.show',$job->id) }}" class="btn btn-primary btn-sm">
                        View
                    </a>

                    <a href="{{ route('jobs.edit',$job->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('jobs.destroy',$job->id) }}" method="POST" class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

<footer class="footer text-center">

    <p class="mb-0">
        © 2026 Job Portal
    </p>

</footer>

</body>
</html>