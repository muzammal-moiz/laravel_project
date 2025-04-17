<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<style>
.clearfix {
    display: flex;
    align-items: center;
    justify-content: space-evenly;
    list-style-type: none;
}

.clearfix li a {
    text-decoration: none;
    color: black;
    font-size: 15px;
}
</style>

<body>
    <div class="container mt-5">
        <div class="row">
            <ul class="navigation clearfix">
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Register</a></li>
                <li><a href="#">Login</a></li>
            </ul>
        </div>
        <div class="row mt-5">
            <div class="col-lg-4 offset-lg-4">
                <h2 class="text-center mb-4">Register User</h2>
                <form action="{{URL::to('insertregister')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" name="fname" class="form-control" id="fullName"
                            placeholder="Enter Full Name">
                    </div>
                    <div class="form-group mt-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter email">
                    </div>
                    <div class="form-group mt-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password"
                            placeholder="Enter password">
                    </div>
                    <div class="form-group mt-2">
                        <label for="imageUpload" class="form-label">Image Upload</label>
                        <input type="file" name="file" class="form-control" id="imageUpload">
                    </div>
                    <div class="row text-center mt-4">
                        <div class="col-lg-12">
                            <button type="submit" name="submit" class="btn btn-primary">Register</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <table class="table mt-5 pt-5">
                    <thead>
                        <tr class="text-center">
                            <th scope="col">#</th>
                            <th scope="col">Full Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Password</th>
                            <th scope="col">Image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registers as $item)
                        <tr class="text-center">
                            <th scope="row">1</th>
                            <td>{{$item->fullname}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->password}}</td>
                            <td><img src="{{ asset('uploade/'.$item->image) }}" alt="" width="100px" height="100px">
                            </td>
                            <td> <a href="{{URL::to('deleteR/'.$item->id)}}" type="button"
                                    class="btn  btn-danger">Danger</a>
                            </td>
                            <td> <a href="{{URL::to('update_register/'.$item->id)}}" type="button"
                                    class="btn btn-success">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>