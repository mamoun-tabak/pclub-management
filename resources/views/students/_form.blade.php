<div class="row">
    <div class="col-md-12">
        <div class="form-group row">
            <label for="name" class="col-md-3 col-form-label">الاسم الثلاثي</label>
            <div class="col-md-9">
                <input type="text" value="{{ old('name', $student->name) }}" name="name" id="name" class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="university_id" class="col-md-3 col-form-label">الرقم الجامعي</label>
            <div class="col-md-9">
                <input type="text" value="{{ old('university_id', $student->university_id) }}" name="university_id" id="university_id" class="form-control @error('university_id') is-invalid @enderror">
                @error('university_id')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="email" class="col-md-3 col-form-label">البريد الالكتروني</label>
            <div class="col-md-9">
                <input type="text" value="{{ old('email', $student->email) }}" name="email" id="email" class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="college" class="col-md-3 col-form-label">التخصص</label>
            <div class="col-md-9">
                <input type="text" value="{{ old('college', $student->college) }}" name="college" id="college" class="form-control @error('college') is-invalid @enderror">
                @error('college')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="level" class="col-md-3 col-form-label">المستوى الدراسي</label>
            <div class="col-md-9">
                <input lang="en" type="number" value="{{ old('level', $student->level) }}" name="level" id="level" class="form-control @error('level') is-invalid @enderror" min="1" max="10">
                @error('level')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="phone" class="col-md-3 col-form-label">رقم الجوال</label>
            <div class="col-md-9">
                <input type="text" value="{{ old('phone', $student->phone) }}" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror">
                @error('phone')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label for="committee" class="col-md-3 col-form-label">اللجنة</label>
            <div class="col-md-9">
                <select name="committee_id" id="committee_id" class="form-control @error('committee_id') is-invalid @enderror">
                    <option value="">اختر اللجنة</option>
                    @foreach ($committees as $id=>$committee)
                        <option value="{{ $id }}" @selected($id == old('committee_id', $student->committee_id))>{{ $committee }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <hr>

        <div class="form-group row mb-0">
            <div class="col-md-9 offset-md-3">
                <button type="submit" class="btn btn-primary ml-1">{{ $student->exists ? "تحديث" : "حفظ" }}</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">رجوع</a>
            </div>
        </div>
    </div>
</div>