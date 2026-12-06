@extends('common.main')

@section('content')

<div class="container mt-4">

    <h1>Calculation Result</h1>

    <p>First Number: {{ $firstNumber }}</p>
    <p>Second Number: {{ $secondNumber }}</p>
    <p>Operation: {{ ucfirst($operation) }}</p>

    <h3>Result: {{ $result }}</h3>

    <a href="{{ url('/calculate') }}" class="btn btn-primary">
        Calculate Again
    </a>

</div>

@endsection