@extends ('common.main')
@section('content')
<form class="row g-3 needs-validation" method="POST" action="{{route('add')}}" novalidate>
    @csrf
        <div class="col-md-4 position-relative">
            <label for="validationCustom01" class="form-label">first name</label>
            <input type="text" name="first_name" class="form-control" id="validationCustom01" required>
            <div class="valid-feedback">
            Looks good!
            </div>
        </div>
        <div class="col-md-4 position-relative">
            <label for="validationCustom02" class="form-label">last name</label>
            <input type="text" name="last_name" class="form-control" id="validationCustom02" required>
            <div class="valid-feedback">
            Looks good!
            </div>
        </div>
        <div class="col-md-4 position-relative">
            <label for="validationCustomUsername" class="form-label">Username</label>
            <div class="input-group has-validation">
            <span class="input-group-text" id="inputGroupPrepend">@</span>
            <input type="text" name="username" class="form-control" id="validationCustomUsername" aria-describedby="inputGroupPrepend" required>
            <div class="invalid-feedback">
                Please choose a username.
            </div>
            </div>
        </div>
        <div class="col-md-6">
            <label for="validationCustom03" class="form-label">City</label>
            <input type="text" name="city" class="form-control" id="validationCustom03" required>
            <div class="invalid-feedback">
            Please provide a valid city.
            </div>
        </div>
        <div class="col-md-3">
            <label for="validationCustom04" class="form-label">ZIP Code</label>
            <input type="text" name="zip" class="form-control" id="validationCustom04" required>
            <div class="invalid-feedback">
            Please provide a valid ZIP code.
            </div>
        </div>
        <div class="col-12">
            
            <select class="form-select" aria-label="Status" name="status">
            <option selected></option> 
            
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}">{{ $status->display_name }}</option>

            @endforeach
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Submit form</button>
        </div>
        </form>
@endsection


