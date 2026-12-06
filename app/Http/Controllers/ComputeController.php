<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComputeController extends Controller
{
    public function index()
    {
        return view('compute.calculate');
    }

    public function compute(Request $request)
    {
        $firstNumber = $request->input('firstnumber');
        $secondNumber = $request->input('secondnumber');
        $operation = $request->input('operation');

        if ($operation == 'sum') {

            $result = $this->sumOfNumbers($firstNumber, $secondNumber);

        } elseif ($operation == 'product') {

            $result = $this->productOfNumbers($firstNumber, $secondNumber);

        } elseif ($operation == 'quotient') {

            if ($secondNumber == 0) {
                return back()->withErrors([
                    'secondnumber' => 'Cannot divide by zero.'
                ])->withInput();
            }

            $result = $this->quotientOfNumbers($firstNumber, $secondNumber);

        } else {

            $result = $this->differenceOfNumbers($firstNumber, $secondNumber);

        }

        return view('compute.calculate', compact('result'));
    }

    public function sumOfNumbers($firstNumber, $secondNumber)
    {
        return $firstNumber + $secondNumber;
    }

    public function productOfNumbers($firstNumber, $secondNumber)
    {
        return $firstNumber * $secondNumber;
    }

    public function quotientOfNumbers($firstNumber, $secondNumber)
    {
        return $firstNumber / $secondNumber;
    }

    public function differenceOfNumbers($firstNumber, $secondNumber)
    {
        return $firstNumber - $secondNumber;
    }
}
