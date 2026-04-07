<div class="modal fade" id="cartModal-{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Images for {{ $item['name'] }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if (isset($item['main_image']))
                    <img src="{{ $item['main_image']['full_path'] }}" class="img-fluid w-50 d-block mx-auto">
                @else
                    <p>No images available.</p>
                @endif
            </div>
        </div>
    </div>
</div>
