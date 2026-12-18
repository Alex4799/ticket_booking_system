@extends('main.admin.layout.master')
@section('title')
    Notification
@endsection
@section('content')
<main class="content p-2 mb-5">
    <div class="container-fluid">
        <div class="table-bg">
            <div>
                <div class="">
                    <div class="">
                        <h5 class=" d-block w-100 text-center">Send Notification</h5>
                    </div>
                    <div class="">
                        <form action="{{route('admin#sendNotification')}}" method="post" class="mt-1">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="mb-1">Title</label>
                                <input type="text" placeholder="Enter title" name="title" class="form-control @error('title') is-invalid @enderror">
                                @error('title')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-4">
                                <label class="mb-1">Movie</label>
                                <select name="movie" class="form-control @error('movie') is-invalid @enderror">
                                    <option value="">Select Movie</option>
                                    @foreach($movie as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endforeach
                                </select>
                                @error('movie')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-4">
                                <label class="mb-1">Promotion</label>
                                <select name="movie" class="form-control @error('promotion') is-invalid @enderror">
                                    <option value="">Select Promotion</option>
                                    @foreach($promotion as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endforeach
                                </select>
                                @error('promotion')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-4">
                                <label class="mb-1">Description</label>
                                <textarea  name="description" class="form-control @error('description') is-invalid @enderror" required></textarea>
                                @error('description')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center my-2">
                                <button type="submit" class="action-btn w-100">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
