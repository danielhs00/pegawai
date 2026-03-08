@extends('layouts.mantis')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Bagian</h4>
        </div>

        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bagian</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bagians as $index => $bagian)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $bagian->nama_bagian }}</td>
                            <td>
                                <a href="{{ route('Bagian.show', $bagian->id) }}">Detail</a>
                                <form action="{{ route('Bagian.destroy', $bagian->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 m-0 align-baseline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
