@extends('layout')
@section('title')
    Edit {{$compensation->name}}
@endsection
@section('content')
    <form action="{{ URL::action('CompensationController@postEditCompensation') }}" method="POST">
        {!! csrf_field() !!}
        <input type="hidden" name="compensation_id" value="{{$compensation->id}}">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" name="name" value="{{ $compensation->name }}">
        </div>
        <div class="form-group">
            <label>Details</label>
            <textarea class="form-control" name="details">{{ $compensation->details }}</textarea>
        </div>
        <div class="form-actions text-center">
            <button type="submit" class=" btn btn-success">
                Update {{ $compensation->name }}
            </button>
        </div>
    </form>
@endsection
