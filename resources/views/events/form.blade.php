<div class="row">
    @include('partials.input', ['name' => 'name', 'id' => 'inputName', 'label' => 'Name', 'value' => $event->name ?? ''])
</div>
<div class="row">
    @include('partials.input', ['name' => 'slug', 'id' => 'inputSlug', 'label' => 'Slug', 'value' => $event->slug ?? ''])
</div>
<div class="row">
    @include('partials.input', ['name' => 'date', 'id' => 'inputDate', 'label' => 'Date', 'placeholder' => 'yyyy-mm-dd', 'value' => $event->date ?? ''])
</div>
