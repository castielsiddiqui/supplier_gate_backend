@extends('layout')


@section('content')
    <form action="{{ URL::action($template->action) }}" method="POST">
        {!! csrf_field() !!}
        @foreach($template->properties as $property)
            @include('templater.form_controls.'.$property->type)
        @endforeach
        <div class="form-actions text-center">
            <button type="submit" class=" btn btn-success">
                Create {{ \Illuminate\Support\Str::singular($template->title) }}
            </button>
        </div>
    </form>
@endsection