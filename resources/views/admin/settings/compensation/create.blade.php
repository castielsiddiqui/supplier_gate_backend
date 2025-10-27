@extends('layout')
@section('title')
    Add a new Compensation
@endsection
@section('content')
    <form action="{{ URL::action('CompensationController@postAddCompensation') }}" method="POST">
        {!! csrf_field() !!}
        <div class="form-group">
            <label class="control-label">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Name...">
        </div>
        <div class="form-group">
            <label class="control-label">Details</label>
            <textarea class="form-control" name="details"></textarea>
        </div>
        <div class="form-actions text-center">
            <button type="submit" class=" btn btn-green">
                Create Compensation & Benefit
            </button>
        </div>
    </form>
@endsection
