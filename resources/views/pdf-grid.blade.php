<!DOCTYPE html>
<html>
<head>
    <title>PDF Grid</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid">
        @if(session('alert'))
    <div class="alert alert-info">
        {{ session('alert') }}
    </div>
  @endif
        <h1 class="my-4">PDF Grid</h1>
        <div class="row">
            @foreach($pdfs as $pdf)
                <div class="col-md-2">
                    <div class="card mb-4">
                        <div class="card-body">
                            <p class="card-title">{{ $pdf->getFilename() }}</p>
                            <iframe src="{{ asset($file_name.'/'.$pdf->getFilename()) }}" width="100%" height="200"></iframe>
                            {{-- <a href="{{ asset($file_name.'/'.$pdf->getFilename()) }}" target="_blank" class="btn btn-primary">View PDF</a> --}}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
