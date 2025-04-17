<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5 pt-5 ">
        <div class="row">
            <div class="col-lg-4 offset-4">
                <form action="{{URL::to('insertRecord')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="">
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Full Name</label>
                            <input type="text" name="fname" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter Full Name">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter email">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                                placeholder="Enter password">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Image Uploads</label>
                            <input type="file" name="file" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="row text-center">
                            <div class="col-lg-4 offset-4">
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <table class="table mt-5 pt-5 mb-5 pb-5">
                <thead>
                    <tr class="text-center">
                        <th scope="col">#</th>
                        <th scope="col">Full Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Password</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $item)
                    <tr class="text-center">
                        <th scope="row">1</th>
                        <td>{{$item->fullname}}</td>
                        <td>{{$item->email}}</td>
                        <td>{{$item->password}}</td>
                        <td> <a href="{{URL::to('deleteRecord/'.$item->id)}}" type="button"
                                class="btn  btn-danger">Danger</a></td>
                        <td> <a href="{{URL::to('updateRecord/'.$item->id)}}" type="button"
                                class="btn btn-success">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>