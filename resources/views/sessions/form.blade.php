<div class="row">
    <div class="col-12 col-lg-4 mb-3">
        <label for="selectType">Type</label>
        @php($type = old('type', $session->type ?? 'talk'))
        <select class="form-control @error('type') is-invalid @enderror" id="selectType" name="type">
            <option value="talk" @selected($type === 'talk')>Talk</option>
            <option value="workshop" @selected($type === 'workshop')>Workshop</option>
        </select>
    </div>
</div>

<div class="row">
    @include('partials.input', ['name' => 'title', 'id' => 'inputTitle', 'label' => 'Title', 'value' => $session->title ?? ''])
</div>
<div class="row">
    @include('partials.input', ['name' => 'speaker', 'id' => 'inputSpeaker', 'label' => 'Speaker', 'value' => $session->speaker ?? ''])
</div>

<div class="row">
    <div class="col-12 col-lg-4 mb-3">
        <label for="selectRoom">Room</label>
        @php($roomId = (string) old('room', $session->room_id ?? ''))
        <select class="form-control @error('room') is-invalid @enderror" id="selectRoom" name="room">
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected($roomId === (string) $room->id)>{{ $room->name }} / {{ $room->channel->name }}</option>
            @endforeach
        </select>
        @error('room')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    @include('partials.input', ['name' => 'cost', 'id' => 'inputCost', 'label' => 'Cost', 'type' => 'number', 'value' => $session->cost ?? ''])
</div>

<div class="row">
    @include('partials.input', ['name' => 'start', 'id' => 'inputStart', 'label' => 'Start', 'placeholder' => 'yyyy-mm-dd HH:MM', 'col' => 'col-12 col-lg-6',
        'value' => isset($session) ? $session->start->format('Y-m-d H:i') : ''])
    @include('partials.input', ['name' => 'end', 'id' => 'inputEnd', 'label' => 'End', 'placeholder' => 'yyyy-mm-dd HH:MM', 'col' => 'col-12 col-lg-6',
        'value' => isset($session) ? $session->end->format('Y-m-d H:i') : ''])
</div>

<div class="row">
    <div class="col-12 mb-3">
        <label for="textareaDescription">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="textareaDescription" name="description" rows="5">{{ old('description', $session->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
