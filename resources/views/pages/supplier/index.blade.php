@extends('layouts.app')

@section('content')

@include('inc.alert')
<div class="container">
    <h1 class="text-decoration-underline">List of Suppliers</h1>
    <a href="{{ route('supplier.showAdd') }}" class="btn btn-primary mt-3">Add new supplier</a>
    <table class="table mt-2">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Brand Name</th>
                <th scope="col">Person in charge</th>
                <th scope="col">Contact</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $supplier)
            <tr>
                <th scope="row">{{ $supplier->id }}</th>
                <td>{{ $supplier->name }}</td>
                <td>{{ $supplier->incharge_name }}</td>
                <td>{{ $supplier->contact_number }}</td>
                <td>
                    <form action="{{ route('supplier.destroy', ['id' => $supplier->id]) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this supplier?')">Delete</button>
                    </form>
                    <a href="{{ route('supplier.showEdit', ['id'=>$supplier->id]) }}" class="btn btn-warning">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
