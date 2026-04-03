@extends('customer.layouts.master')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(empty($cart))
            <h4 class="text-center">Keranjang Anda Kosong</h4>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Gambar</th>
                            <th scope="col">Menu</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Total</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $subtotal = 0; @endphp
                        @foreach($cart as $item)
                            @php
                                $totalPrice = $item['price'] * $item['qty'];
                                $subtotal += $totalPrice;
                            @endphp
                            <tr>
                                <th scope="row">
                                    <div class="d-flex align-items-center">
                                        {{-- Perbaikan URL Gambar --}}
                                        <img src="{{ Str::startsWith($item['image'], 'http') ? $item['image'] : asset('img_item_upload/'. $item['image']) }}" 
                                             class="img-fluid" style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>
                                </th>
                                <td><p class="mb-0 mt-4">{{ $item['name'] }}</p></td>
                                <td><p class="mb-0 mt-4">Rp{{ number_format($item['price'], 0, ',', '.') }}</p></td>
                                <td>
                                    <div class="input-group quantity mt-4" style="width: 100px;">
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-minus rounded-circle bg-light border" onclick="updateQuantity('{{ $item['id'] }}', -1)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        {{-- PERBAIKAN: Tag ditutup dengan benar dan ID sinkron --}}
                                        <input id="qty{{ $item['id'] }}" type="text" class="form-control form-control-sm text-center border-0" value="{{ $item['qty'] }}" readonly>
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-plus rounded-circle bg-light border" onclick="updateQuantity('{{ $item['id'] }}', +1)">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td><p class="mb-0 mt-4">Rp{{ number_format($totalPrice, 0, ',', '.') }}</p></td>
                                <td>
                                    <button class="btn btn-md rounded-circle bg-light border mt-4" onclick="removeFromCart('{{ $item['id'] }}')">
                                        <i class="fa fa-times text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $tax = $subtotal * 0.1;
                $total = $subtotal + $tax;
            @endphp

            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('cart.clear') }}" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus semua item dari keranjang?')">Hapus Semua</a>
            </div>
            <div class="row g-4 justify-content-end mt-1">
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="bg-light rounded p-4">
                        <h2 class="display-6 mb-4">Total Pesanan</h2>
                        <div class="d-flex justify-content-between mb-4">
                            <h5>Subtotal</h5>
                            <p>Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Pajak (10%)</p>
                            <p>Rp {{ number_format($tax, 0, ',', '.') }}</p>
                        </div>
                        <div class="py-4 mb-4 border-top d-flex justify-content-between">
                            <h5>Total</h5>
                            <h5>Rp {{ number_format($total, 0, ',', '.') }}</h5>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 py-3">Lanjut ke Pembayaran</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
    // Gunakan window. agar fungsi bersifat global
    window.updateQuantity = function(itemId, change) {
        const qtyInput = document.getElementById('qty' + itemId);
        if (!qtyInput) return;

        let newQty = parseInt(qtyInput.value) + change;

        if (newQty < 1) {
            if (confirm('Hapus item dari keranjang?')) {
                removeFromCart(itemId);
            }
            return;
        }

        fetch("{{ route('cart.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ id: itemId, qty: newQty })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload(); 
            } else {
                alert('Gagal memperbarui keranjang');
            }
        })
        .catch(err => console.error(err));
    };

    window.removeFromCart = function(itemId) {
        if (confirm('Yakin ingin menghapus?')) {
            fetch("{{ route('cart.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ id: itemId, qty: 0 })
            }).then(() => location.reload());
        }
    };
</script>
@endsection