@extends('backend.layouts.master')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h4 class="card-title">Banner List</h4>
            </div>
            <div class="col-md-6 text-end">
                <a class="btn btn-primary" href="{{ route('banners.create') }}">
                    <i class="bi bi-plus"></i> Add New Banner
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <x-table :columns="['#','Image','Title','Small Title','Status','Action']">
            @forelse($banners as $key => $data)
            <tr class="text-center">
                <td>{{ $key + 1 }}</td>
                <td>
                    @php
                        $img = $data->image ? 'backend/assets/images/banners/'.$data->image : null;
                    @endphp
                    @if ($img && file_exists(public_path($img)))
                        <img src="{{ asset($img) }}" alt="{{ $data->title }}" style="width:60px;height:60px;object-fit:cover;">
                    @else
                        <span>No Image</span>
                    @endif
                </td>
                <td>{{ $data->title ?? '' }}</td>
                <td>{{ $data->small_title ?? '' }}</td>
                <td>
                    @if ($data->status == 1)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <a class="btn btn-info btn-sm" href="{{ route('banners.edit', $data->id) }}" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('banners.destroy', $data->id) }}" method="POST"
                        style="display: inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure to delete?')" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No Data Found</td>
            </tr>
            @endforelse
        </x-table>
    </div>
</div>

@endsection

