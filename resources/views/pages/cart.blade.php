@extends('layouts.app')

@section('title')
  Store Category Page
@endsection

@section('content')
<div class="page-content page-cart">
    <section class="store-breadcrumbs" data-aos="fade-down" data-aos-delay="100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <section class="store-cart">
        <div class="container">
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-12 table-responsive">
                    <table class="table table-borderless table-cart" aria-describedby="Cart">
                        <thead>
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Name & Seller</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Price</th>
                                <th scope="col">Menu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $subTotal = 0;
                              $totalPrice = 0
                            @endphp
                            @foreach ($carts as $cart)
                            <tr>
                                <td style="width: 25%;">
                                    @if ($cart->product->galleries)
                                    <img src="{{ Storage::url($cart->product->galleries->first()->photos) }}" alt="" class="cart-image" />
                                    @endif
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">{{ $cart->product->name }}</div>
                                    <div class="product-subtitle">{{ $cart->product->user->store_name }}</div>
                                </td>
                                <td style="width: 10%;">
                                    <div class="product-title">
                                        <input type="number" class="form-control" style="max-width: 65px" name="qty" id="qty" >
                                    </div>
                                </td>
                                <td style="width: 35%;">
                                    <div class="product-title">Rp. {{ number_format($cart->product->price, 0, ',', '.') }}</div>
                                    <div class="product-subtitle">Rupiah</div>
                                </td>
                                <td style="width: 20%;">
                                    <form action="{{ route('cart-delete', $cart->id) }}" method="POST">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-remove-cart">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @php
                              $totalPrice += $cart->product->price
                            @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" data-aos="fade-up" data-aos-delay="150">
                <div class="col-12">
                    <hr />
                </div>
                <div class="col-12">
                    <h2 class="mb-4">Shipping Details</h2>
                </div>
            </div>
            <form action="{{route('checkout')}}" id="locations" enctype="multipart/form-data" method="POST">
                @csrf
                <input type="hidden" name="total_price" value="{{ $totalPrice }}">
                <div class="row mb-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-md-6">
                        <div class="form-group">
                          <label for="addressOne">Address 1</label>
                          <input
                            type="text"
                            class="form-control"
                            id="addressOne"
                            aria-describedby="emailHelp"
                            name="address_one"
                            value="{{ Auth::user()->address_one }}"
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
                            value="{{ Auth::user()->address_two }}"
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
                                        value="{{ Auth::user()->zip_code }}"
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
                                                    value="{{ Auth::user()->country }}"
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
                                                    value="{{ Auth::user()->phone_number }}"
                                                  />
                                                </div>
                                                        </div>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-12">
                        <hr />
                    </div>
                    <div class="col-12">
                        <h2>Payment Informations</h2>
                    </div>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-4 col-md-2">
                        <div class="product-title">$10</div>
                        <div class="product-subtitle">Country Tax</div>
                    </div>
                    <div class="col-4 col-md-3">
                        <div class="product-title">$280</div>
                        <div class="product-subtitle">Product Insurance</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="product-title">$580</div>
                        <div class="product-subtitle">Ship to Jakarta</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="product-title text-success">Rp. {{ number_format($totalPrice ?? 0, 0, ',', '.') }}</div>
                        <div class="product-subtitle">Total</div>
                    </div>
                    <div class="col-8 col-md-3">
                        <button type="submit" class="btn btn-success mt-4 px-4 btn-block">Checkout Now</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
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
      this.provinces_id = '{{ Auth::user()->province_id }}';
      
     
      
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
              this.regencies_id = '{{ Auth::user()->regencies_id }}';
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
              this.districts_id = '{{ Auth::user()->district_id }}';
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
              this.villages_id = '{{ Auth::user()->village_id }}';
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
