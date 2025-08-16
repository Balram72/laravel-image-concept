<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>File Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-2">File Upload</h2>
            </div>
        </div>
        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-12">
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    @error('photo')
                       <div class="alert alert-danger mb-1 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12"> 
                    <button type="submit" class="btn btn-primary mt-2">Upload</button>
                </div>
            </div>
        </form>
        <div class="row">
            <div class="col-6">
                @if (session('status'))
                    <div class="alert alert-success">
                           {{ session('status') }}
                    </div> 
                @endif
            </div>
        </div>
        <div class="row mt-3">
            @foreach ($users as $user)
                <div class="col-2" >
                    <img src="{{ asset('/storage/' . $user->file_name) }}" alt="" class="img-fluid img-thumbnail" style="border: 1px solid red">
                    <form action="{{ route('user.destroy',$user->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm mt-2">Delete</button>
                    </form>
                    <a href="{{ route('user.edit',$user->id) }}" class="btn btn-info btn-sm mt-2">Update Image</a>
                </div>
            @endforeach
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</html>