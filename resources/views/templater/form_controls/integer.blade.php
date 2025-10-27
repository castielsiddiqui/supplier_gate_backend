<div class="form-group">
    <label for="{{$property->name}}" class="col-sm-2 control-label">{{ $property->displayName }}</label>
    <div class="col-sm-10">
        <input name="{{$property->name}}" type="number" class="form-control" id="{{$property->name}}" placeholder="{{$property->displayName}}">
    </div>
</div>
