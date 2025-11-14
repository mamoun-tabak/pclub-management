<div class="row">
    <div class="col-lg-6"></div>
    <div class="col-lg-6">
        <form method="GET">
            <div class="row">
                <div class="col-lg-6 py-1">
                    @includeWhen(!empty($committees), 'students._committee-selection')
                </div>
                <div class="col-lg-6 py-1">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="search" value="{{ request()->query('search') }}" id="search-input" placeholder="بــحـث..." aria-label="Search..." aria-describedby="button-addon2">
                        <div class="input-group-append">
                            @if (request()->filled('search') || request()->filled('committee_id'))
                                <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('search-input').value = '', document.getElementById('search-select').value = '',  this.form.submit()">
                                    <i class="fa fa-refresh"></i>
                                </button>
                            @endif
                            <button class="btn btn-outline-secondary" type="submit" id="button-addon2">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>