<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UKSG Overlay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin') }}">UKSG Overlay</a>
    </div>
</nav>

<div class="container my-5">
    <form action="{{ route('admin.store') }}" method="post">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-4">
                <h4>Host</h4>
                <div class="mb-3">
                    <label for="host" class="form-label">Name</label>
                    <input type="text" class="form-control @error('host') is-invalid @enderror" id="host" name="host" value="{{ old('host', $host->name) }}">
                </div>
                <div class="mb-3 col-5">
                    <label for="host_pronouns" class="form-label">Pronouns</label>
                    <input type="text" class="form-control @error('host_pronouns') is-invalid @enderror" id="host_pronouns" name="host_pronouns" value="{{ old('host_pronouns', $host->pronouns) }}">
                </div>
            </div>
            <div class="col-4">
                <h4>Commentator 1</h4>
                <div class="mb-3">
                    <label for="comm1" class="form-label">Name</label>
                    <input type="text" class="form-control @error('comm1') is-invalid @enderror" id="comm1" name="comm1" value="{{ old('comm1', $comm1->name) }}">
                </div>
                <div class="mb-3 col-5">
                    <label for="comm1_pronouns" class="form-label">Pronouns</label>
                    <input type="text" class="form-control @error('comm1_pronouns') is-invalid @enderror" id="comm1_pronouns" name="comm1_pronouns" value="{{ old('comm1_pronouns', $comm1->pronouns) }}">
                </div>
            </div>
            <div class="col-4">
                <h4>Commentator 2</h4>
                <div class="mb-3">
                    <label for="comm2" class="form-label">Name</label>
                    <input type="text" class="form-control @error('comm2') is-invalid @enderror" id="comm2" name="comm2" value="{{ old('comm2', $comm2->name) }}">
                </div>
                <div class="mb-3 col-5">
                    <label for="comm2_pronouns" class="form-label">Pronouns</label>
                    <input type="text" class="form-control @error('comm2_pronouns') is-invalid @enderror" id="comm2_pronouns" name="comm2_pronouns" value="{{ old('comm2_pronouns', $comm2->pronouns) }}">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary pull-right">Submit</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
