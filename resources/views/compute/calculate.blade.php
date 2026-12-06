@extends('common.main')

@section('content')

<div class="container mt-4">

    <h1 class="mb-4">Calculator</h1>

    <form method="POST" action="{{ route('calculate.submit') }}">
        @csrf

        <div class="mb-3">
            <label for="firstnumber" class="form-label">
                First Input
            </label>

            <input
                type="number"
                step="any"
                class="form-control"
                id="firstnumber"
                name="firstnumber"
                value="{{ old('firstnumber') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="secondnumber" class="form-label">
                Second Input
            </label>

            <input
                type="number"
                step="any"
                class="form-control"
                id="secondnumber"
                name="secondnumber"
                value="{{ old('secondnumber') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="operation" class="form-label">
                Operation
            </label>

            <select
                class="form-select"
                id="operation"
                name="operation"
                required
            >
                <option value="sum">Sum (+)</option>
                <option value="product">Product (×)</option>
                <option value="quotient">Quotient (÷)</option>
                <option value="difference">Difference (−)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Calculate
        </button>

    </form>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @isset($result)
        <div class="alert alert-success mt-4">
            <strong>Result:</strong> {{ $result }}
        </div>
    @endisset

</div>

@endsection
