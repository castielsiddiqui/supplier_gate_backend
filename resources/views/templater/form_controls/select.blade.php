<div class="form-group">
    <label for="{{$property->name}}" class="col-sm-2 control-label">{{ $property->displayName }}</label>

    <div class="col-sm-10">
        <select @if($property->extras['multiple']) multiple="multiple" @endif name="{{$property->name}}"
                class="{{$property->extras['class']}}"
                id="{{$property->name}}">

            @foreach($property->extras['options'] as $extra)
                <option value="{{$extra['value']}}">{{$extra['name']}}</option>
            @endforeach
        </select>
    </div>
</div>