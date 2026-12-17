@extends('layouts.app')

@section('pagename', 'CCR2 Admin')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">CCR2 Admin</h5>
            <p class="card-text text-700">CCR2 admin placeholder</p>
            <a href="{{ route('ccr.index') }}" class="btn btn-phoenix-secondary">Back to CCR2</a>
        </div>
    </div>
@endsection
