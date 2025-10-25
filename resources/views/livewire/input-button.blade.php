<div>
    <input type="text" wire:model="inputValue" wire:input="checkInput" class="form-control" placeholder="Nhập vào đây...">
    <button class="btn btn-primary mt-2" {{ $inputValue ? '' : 'disabled' }}>
        Submit
    </button>
</div>
