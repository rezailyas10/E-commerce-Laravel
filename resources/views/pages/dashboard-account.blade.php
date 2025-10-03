@extends('layouts.dashboard')

@section('title')
  Account Setting
@endsection

@section('content')
<div
  class="section-content section-dashboard-home"
  data-aos="fade-up"
>
  <div class="container-fluid">
    <div class="dashboard-heading">
      <h2 class="dashboard-title">My Account</h2>
      <p class="dashboard-subtitle">
        Update your current profile
      </p>
    </div>
    <div class="dashboard-content">
      <div class="row">
        <div class="col-12">
          <form action="{{ route('dashboard-settings-redirect', 'dashboard-settings-account') }}" method="POST" enctype="multipart/form-data" id="locations">
            @csrf
  <div class="card">
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-md-6">
<div class="form-group">
  <label for="name">Your Name</label>
  <input
    type="text"
    class="form-control"
    id="name"
    aria-describedby="emailHelp"
    name="name"
    value="{{ $user->name }}"
  />
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="email">Your Email</label>
  <input
    type="email"
    class="form-control"
    id="email"
    aria-describedby="emailHelp"
    name="email"
    value="{{ $user->email }}"
  />
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="email">Your Password</label>
  <input
    type="password"
    class="form-control"
    id="password"
    aria-describedby="passwordHelp"
    name="password"
  />
  <small>Kosongan jika tidak ingin mengganti password</small>
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="addressOne">Address 1</label>
  <input
    type="text"
    class="form-control"
    id="addressOne"
    aria-describedby="emailHelp"
    name="address_one"
    value="{{ $user->address_one }}"
  />
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="addressTwo">Address 2</label>
  <input
    type="text"
    class="form-control"
    id="addressTwo"
    aria-describedby="emailHelp"
    name="address_two"
    value="{{ $user->address_two }}"
  />
</div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
              <label for="province_id">Province</label>
              <select name="province_id" id="provinces_id" class="form-control" v-if="provinces" v-model="provinces_id">
                  <option v-for="province in provinces" :value="province.id">@{{ province.name }}</option>
              </select>
              <select v-else class="form-control"></select>
          </div>
      </div>
      <div class="col-md-4">
          <div class="form-group">
              <label for="regencies_id">City</label>
              <select name="regencies_id" id="regencies_id" class="form-control" v-if="regencies" v-model="regencies_id">
                  <option v-for="regency in regencies" :value="regency.id">@{{ regency.name }}</option>
              </select>
              <select v-else class="form-control"></select>
          </div>
      </div>
      <div class="col-md-4">
          <div class="form-group">
              <label for="district_id">Kecamatan</label>
              <select name="district_id" id="districts_id" class="form-control" v-if="districts" v-model="districts_id">
                  <option v-for="district in districts" :value="district.id">@{{ district.name }}</option>
              </select>
              <select v-else class="form-control"></select>
          </div>
      </div>
      <div class="col-md-4">
          <div class="form-group">
              <label for="village_id">Kelurahan</label>
              <select name="village_id" id="villages_id" class="form-control" v-if="villages" v-model="villages_id">
                  <option v-for="village in villages" :value="village.id">@{{ village.name }}</option>
              </select>
              <select v-else class="form-control"></select>
          </div>
      </div>
        <div class="col-md-4">
<div class="form-group">
  <label for="postalCode">Postal Code</label>
  <input
    type="text"
    class="form-control"
    id="postalCode"
    name="zip_code"
    value="{{ $user->zip_code }}"
  />
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="country">Country</label>
  <input
    type="text"
    class="form-control"
    id="country"
    name="country"
    value="{{ $user->country }}"
  />
</div>
        </div>
        <div class="col-md-6">
<div class="form-group">
  <label for="mobile">Mobile</label>
  <input
    type="text"
    class="form-control"
    id="mobile"
    name="phone_number"
    value="{{ $user->phone_number }}"
  />
</div>
        </div>
      </div>
      <div class="row">
        <div class="col text-right">
<button
  type="submit"
  class="btn btn-success px-5"
>
  Save Now
</button>
        </div>
      </div>
    </div>
  </div>
</form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@push('addon-script')
<script src="/vendor/vue/vue.js"></script>
<script src="https://unpkg.com/vue-toasted"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  var locations = new Vue({
  el: "#locations",
  mounted() {
    AOS.init();
    this.getProvince();
    // Inisialisasi nilai-nilai default
    this.provinces_id = '{{ $user->province_id }}';
    
   
    
  },
  data: {
    provinces: null,
    regencies: null,
    districts: null,
    villages: null,
    provinces_id: null,
    regencies_id: null,
    districts_id: null,
    villages_id: null,
  },
  methods: {
    getProvince() {
      var self = this;
      axios.get('{{ route('api-provinces') }}')
        .then((response) => {
          self.provinces = response.data;
          // Set nilai provinces_id jika ada, dan panggil getRegency()
          if (self.provinces_id) {
            self.getRegency();
            this.regencies_id = '{{ $user->regencies_id }}';
          }
        })
        .catch((error) => {
          console.error('Error fetching provinces:', error);
        });
    },
    getRegency() {
      var self = this;
      axios.get('{{ route('api-regencies', '') }}/' + self.provinces_id)
        .then((response) => {
          self.regencies = response.data;
          // Set nilai regencies_id jika ada, dan panggil getDistrict()
          if (self.regencies_id) {
            self.getDistrict();
            this.districts_id = '{{ $user->district_id }}';
          }
        })
        .catch((error) => {
          console.error('Error fetching regencies:', error);
        });
    },
    getDistrict() {
      var self = this;
      axios.get('{{ route('api-districts', '') }}/' + self.regencies_id)
        .then((response) => {
          self.districts = response.data;
          // Set nilai districts_id jika ada, dan panggil getVillage()
          if (self.districts_id) {
            self.getVillage();
            this.villages_id = '{{ $user->village_id }}';
          }
        })
        .catch((error) => {
          console.error('Error fetching districts:', error);
        });
    },
    getVillage() {
      var self = this;
      axios.get('{{ route('api-villages', '') }}/' + self.districts_id)
        .then((response) => {
          self.villages = response.data;
        })
        .catch((error) => {
          console.error('Error fetching villages:', error);
        });
    }
  },
  watch: {
    provinces_id(val) {
      // Reset nilai yang tergantung jika provinces_id berubah
      this.regencies_id = null;
      this.districts_id = null;
      this.villages_id = null;
      if (val) {
        this.getRegency();
      }
    },
    regencies_id(val) {
      // Reset nilai yang tergantung jika regencies_id berubah
      this.districts_id = null;
      this.villages_id = null;
      if (val) {
        this.getDistrict();
      }
    },
    districts_id(val) {
      // Reset nilai yang tergantung jika districts_id berubah
      this.villages_id = null;
      if (val) {
        this.getVillage();
      }
    }
  }
});


</script>
@endpush
