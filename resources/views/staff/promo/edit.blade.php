@extends('templates.app')

@section('navbar')
    <form class="container mt-5" method="POST" action="{{ route('staff.promos.update', $promos['id'])}}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" id="promo_code" class="form-control @error('promo_code') is-invalid @enderror" value="{{ $promos['promo_code']}}">
                @error('promo_code')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Tipe Promo</label>
                <select name="type" id="type" class="form-control">
                    <option value="">Pilih Promo</option>
                    <option value="percent"{{ $promos['type'] == 'percent' ? 'selected' : '' }}>%</option>
                    <option value="rupiah"{{ $promos['type'] == 'rupiah' ? 'selected' : '' }}>Rupiah</option>
                </select>
                @error('type')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Potongan</label>
                <input type="text" name="discount" id="discount" class="form-control @error('discount') is-invalid @enderror" value="{{ $promos['discount']}}">
                @error('discount')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
@endsection
