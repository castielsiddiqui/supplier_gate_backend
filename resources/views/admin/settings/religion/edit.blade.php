@extends('layout')
@section('title')
    Edit {{$religion->name}}
@endsection
@section('content')
    <form action="{{ URL::action('ReligionController@postEditReligion') }}" method="POST">
        {!! csrf_field() !!}
        <input type="hidden" name="religion_id" value="{{$religion->id}}">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" name="name" value="{{ $religion->name }}">
        </div>
        <div class="form-actions text-center">
            <button type="submit" class=" btn btn-success">
                Update {{ $religion->name }}
            </button>
        </div>
    </form>
@endsection