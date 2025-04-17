<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-5 pt-5 ">
        <div class="row">
            <h1 class="text-center">Update Record</h1>
            <div class="col-lg-4 offset-4 mt-5">
                <form action="{{URL::to('update')}}" method="POST">
                    @csrf
                    <div class="">
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Full Name</label>
                            <input type="text" name="fname" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter Full Name" value="{{$user->fullname}}">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter email" value="{{$user->email}}">
                        </div>
                        <input type="hidden" name="id" value="{{$user->id}}">
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="text" name="password" class="form-control" id="exampleInputPassword1"
                                placeholder="Enter password" value="{{$user->password}}">
                        </div>
                        <div class="row text-center">
                            <div class="col-lg-4 offset-4">
                                <button type="submit" name="update" class="btn btn-primary">update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>