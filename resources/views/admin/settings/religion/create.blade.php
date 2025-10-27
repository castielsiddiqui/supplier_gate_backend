@extends('layout')
@section('title')
    Create a new Religion
@endsection
@section('content')
    <form action="{{ URL::action('ReligionController@postAddReligion') }}" method="POST">
        {!! csrf_field() !!}
        <div class="form-group">
            <label class="control-label">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Name...">
        </div>
        <div class="form-actions text-center">
            <button type="submit" class=" btn btn-green">
                Create Religion
            </button>
        </div>
    </form>
@endsection