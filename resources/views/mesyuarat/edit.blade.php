@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Kemaskini Mesyuarat</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('mesyuarat.update', $mesyuarat) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tajuk" class="form-label">Tajuk Mesyuarat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tajuk') is-invalid @enderror" 
                               id="tajuk" name="tajuk" value="{{ old('tajuk', $mesyuarat->tajuk) }}" required>
                        @error('tajuk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label">Jenis Mesyuarat <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="biasa" {{ old('jenis', $mesyuarat->jenis) == 'biasa' ? 'selected' : '' }}>Mesyuarat Biasa</option>
                            <option value="agung" {{ old('jenis', $mesyuarat->jenis) == 'agung' ? 'selected' : '' }}>Mesyuarat Agung</option>
                            <option value="khas" {{ old('jenis', $mesyuarat->jenis) == 'khas' ? 'selected' : '' }}>Mesyuarat Khas</option>
                            <option value="jawatankuasa" {{ old('jenis', $mesyuarat->jenis) == 'jawatankuasa' ? 'selected' : '' }}>Mesyuarat Jawatankuasa</option>
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tarikh" class="form-label">Tarikh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tarikh') is-invalid @enderror" 
                               id="tarikh" name="tarikh" value="{{ old('tarikh', $mesyuarat->tarikh->format('Y-m-d')) }}" required>
                        @error('tarikh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="masa" class="form-label">Masa <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('masa') is-invalid @enderror" 
                               id="masa" name="masa" value="{{ old('masa', $mesyuarat->masa->format('H:i')) }}" required>
                        @error('masa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="akan_datang" {{ old('status', $mesyuarat->status) == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                            <option value="sedang_berlangsung" {{ old('status', $mesyuarat->status) == 'sedang_berlangsung' ? 'selected' : '' }}>Sedang Berlangsung</option>
                            <option value="selesai" {{ old('status', $mesyuarat->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditunda" {{ old('status', $mesyuarat->status) == 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label for="tempat" class="form-label">Tempat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tempat') is-invalid @enderror" 
                               id="tempat" name="tempat" value="{{ old('tempat', $mesyuarat->tempat) }}" required>
                        @error('tempat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('mesyuarat.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Kemaskini</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection