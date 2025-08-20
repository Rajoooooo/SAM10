@extends('app/layout')

@section('content')
    <h1>WithDraw Index</h1>

    <form id="WithdrawForm">
        @csrf
        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="text" name="amount" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>

        <h1 id="amount_total" class="mt-3 text-success"class="mt-3 text-success"></h1>
    </form>

    <div id="result" class="mt-3 alert alert-info d-none"></div>
@endsection