@extends('admin.layout')

@section('content')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Новый товар</h1>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Название товара</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea style="resize: none" name="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">Цена и сведения</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Цена (₽)</label>
                            <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Артикул (SKU)</label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}" placeholder="Оставьте пустым для автогенерации">
                            @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Минимальный заказ (количество)</label>
                        <input type="number" name="min_quantity" class="form-control @error('min_quantity') is-invalid @enderror" value="{{ old('min_quantity', 1) }}" min="1" required>
                        @error('min_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <p class="text-muted small mb-0"><i class="bi bi-info-circle"></i> Остатки товаров управляются в разделе "Остатки товаров" по складам</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Категория</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Выберите категорию</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Изображение</label>
                        <div class="btn-group w-100 mb-2" role="group">
                            <input type="radio" class="btn-check" name="image_type" id="image_upload" value="upload" checked>
                            <label class="btn btn-outline-secondary" for="image_upload">
                                <i class="bi bi-upload"></i> Загрузить файл
                            </label>
                            
                            <input type="radio" class="btn-check" name="image_type" id="image_url" value="url">
                            <label class="btn btn-outline-secondary" for="image_url">
                                <i class="bi bi-link"></i> URL адрес
                            </label>
                        </div>
                        
                        <input type="file" id="image_url_file" name="image_url_file" class="form-control @error('image_url_file') is-invalid @enderror" accept="image/*">
                        <input type="url" id="image_url_text" name="image_url_text" class="form-control @error('image_url_text') is-invalid @enderror" placeholder="https://example.com/image.jpg" style="display: none;">
                        
                        @error('image_url_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @error('image_url_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const uploadRadio = document.getElementById('image_upload');
                            const urlRadio = document.getElementById('image_url');
                            const uploadInput = document.getElementById('image_url_file');
                            const urlInput = document.getElementById('image_url_text');
                            
                            function updateInputs() {
                                if (uploadRadio.checked) {
                                    uploadInput.style.display = 'block';
                                    urlInput.style.display = 'none';
                                    urlInput.removeAttribute('required');
                                } else {
                                    uploadInput.style.display = 'none';
                                    urlInput.style.display = 'block';
                                    uploadInput.removeAttribute('required');
                                }
                            }
                            
                            uploadRadio.addEventListener('change', updateInputs);
                            urlRadio.addEventListener('change', updateInputs);
                        });
                    </script>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                        <label class="form-check-label" for="is_active">Опубликовать товар</label>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary w-100">Создать товар</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
