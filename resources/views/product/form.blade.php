@extends('layouts.loja_exteriores')

@php $editar = isset($item); @endphp

@section('content')
    <div class="pageHead">
        <h1>{{ $editar ? 'Editar produto' : 'Novo produto' }}</h1>
    </div>

    <div class="form-box wide">
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" id="productForm"
              action="{{ $editar ? route('products.update', $item->id) : route('products.store') }}">
            @csrf
            @if($editar)
                @method('PUT')
            @endif

            <label for="name">Nome do produto</label>
            <input id="name" name="name" type="text" placeholder="Ex: Mesa de jantar em teca"
                   value="{{ old('name', $item->Name ?? '') }}" required>

            <label for="desc">Descrição</label>
            <textarea id="desc" name="desc" rows="4" maxlength="255"
                      placeholder="Descrição do produto (mínimo 5 caracteres)" required>{{ old('desc', $item->Description ?? '') }}</textarea>

            <label for="cat">Categoria</label>
            <select id="cat" name="cat" required>
                <option value="">— Escolher —</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('cat', $item->category_id ?? '') == $categoria->id)>{{ $categoria->Name }}</option>
                @endforeach
            </select>

            <div class="two-cols">
                <div>
                    <label for="material">Material</label>
                    <input id="material" name="material" type="text" placeholder="Ex: Teca maciça"
                           value="{{ old('material', $item->Material ?? '') }}">
                </div>
                <div>
                    <label for="cost">Preço (€)</label>
                    <input id="cost" name="cost" type="number" step="0.01" min="0.01" placeholder="Ex: 899.00"
                           value="{{ old('cost', $item->Cost ?? '') }}" required>
                </div>
            </div>

            <label for="img">Imagem (caminho local ou URL)</label>
            <input id="img" name="img" type="text" placeholder="/img/1.jpg ou https://..."
                   value="{{ old('img', $item->img ?? '') }}" required>

            <div class="upload">
                <img id="imgPreview" alt="Pré-visualização"
                     src="{{ old('img', $item->img ?? '') }}"
                     style="{{ old('img', $item->img ?? '') ? '' : 'display:none' }}">
                <button type="button" class="button" id="uploadWidgetBtn">Escolher imagem</button>
                <small>JPG, PNG ou WEBP, até 2 MB.</small>
            </div>

            <div class="form-buttons">
                <a class="button" href="{{ $editar ? route('products.show', $item->id) : route('products.index') }}">Voltar</a>
                <button type="submit" class="button">Gravar</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cloudName = @json(env('CLOUDINARY_CLOUD_NAME'));
    const uploadPreset = @json(env('CLOUDINARY_UPLOAD_PRESET'));
    const btn = document.getElementById('uploadWidgetBtn');
    const imgInput = document.getElementById('img');
    const preview = document.getElementById('imgPreview');

    function updatePreview() {
        const value = imgInput.value.trim();
        if (value) {
            preview.src = value;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    imgInput.addEventListener('input', updatePreview);

    if (!cloudName || !uploadPreset) {
        btn.addEventListener('click', function () {
            alert('Falta configurar CLOUDINARY_CLOUD_NAME e CLOUDINARY_UPLOAD_PRESET no .env');
        });
        return;
    }

    const widget = cloudinary.createUploadWidget({
        cloudName: cloudName,
        uploadPreset: uploadPreset,
        sources: ['local', 'url'],
        multiple: false,
        maxFiles: 1,
        cropping: false,
        clientAllowedFormats: ['jpg', 'jpeg', 'png', 'webp'],
        maxImageFileSize: 2000000
    }, function (error, result) {
        if (!error && result && result.event === 'success') {
            imgInput.value = result.info.secure_url;
            updatePreview();
        }
        if (error) {
            alert('Erro no upload: ' + (error.message || error));
        }
    });

    btn.addEventListener('click', function () { widget.open(); });
});
</script>
@endpush
