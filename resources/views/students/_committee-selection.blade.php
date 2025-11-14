<select id="search-select" class="custom-select" name="committee_id" onchange="this.form.submit()">
    <option value="" selected>كل اللجان</option>
    @foreach ($committees as $id=>$committee)
        <option value="{{ $id }}" @if( $id == request("committee_id")) selected @endif>{{ $committee }}</option>
    @endforeach
</select>