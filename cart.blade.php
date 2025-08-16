<?php

use App\Models\Khachhang;
use Illuminate\Support\Facades\Auth;
?>
@extends('layout')
@section('content')

<style>
    .quantity-input {
        display: flex;
        align-items: center;
    }

    .quantity-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: #fff;
        cursor: pointer;
        padding: 8px 15px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-weight: bold;
        font-size: 14px;
        border-radius: 5px;
    }

    .quantity-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .quantity-field::-webkit-outer-spin-button,
    .quantity-field::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .quantity-field {
        width: 50px;
        text-align: center;
        padding: 8px 0px;
        outline: none;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin: 0 5px;
    }
    
    .table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px;
        font-weight: bold;
    }
    
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #eee;
    }
    
    .btn {
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    .stock-info {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }
    
    .stock-warning {
        color: #ff4757;
        font-weight: bold;
    }
</style>

<div class="body">
    @if(Session::has('error'))
    <div id="errorMessage" class="alert alert-danger" role="alert">
        {{ Session::pull('error') }}
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('errorMessage').style.display = 'none';
        }, 2000);
    </script>
    @endif

    @if(Session::has('success'))
    <div id="successMessage" class="alert alert-success" role="alert">
        {{ Session::pull('success') }}
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('successMessage').style.display = 'none';
        }, 2000);
    </script>
    @endif
    
    <div class="body__mainTitle">
        <h2><i class="fas fa-shopping-cart text-primary"></i> Giỏ hàng của bạn</h2>
    </div>
    
    <table id="cart" class="table table-hover table-condensed">
        <thead>
            <tr>
                <th>Ảnh sản phẩm</th>
                <th>Tên sản phẩm</th>
                <th>Giá gốc</th>
                <th>Giảm giá</th>
                <th>Giá khuyến mại</th>
                <th>Số lượng</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @if($cartItems->isNotEmpty())
            @foreach($cartItems as $item)
            @php 
                $total += $item->giakhuyenmai * $item->quantity;
                $availableQuantity = $item->soluong - $item->soluongban;
            @endphp

            <tr data-id="{{ $item->id }}">
                <td><img src="{{ asset($item->anhsp) }}" width="100" height="100" class="img-responsive" style="border-radius: 10px;" /></td>
                <td>
                    <div><strong>{{ $item->tensp }}</strong></div>
                    <div class="stock-info">
                        <i class="fas fa-box"></i> Còn lại: 
                        @if($availableQuantity > 0)
                            <span class="text-success">{{ $availableQuantity }}</span>
                        @else
                            <span class="stock-warning">Hết hàng</span>
                        @endif
                    </div>
                    <button class="btn btn-danger btn-sm cart_remove mt-2">
                        <i class="fa fa-trash-o"></i> Xóa
                    </button>
                </td>
                <td data-th="Price">{{ number_format($item->giasp, 0, ',', '.') }}₫</td>
                <td data-th="Price">
                    @if($item->giamgia > 0)
                        <span class="badge badge-warning">-{{ $item->giamgia }}%</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td data-th="Subtotal" class="text-center">
                    <strong>{{ number_format($item->giakhuyenmai, 0, ',', '.') }}₫</strong>
                </td>

                <td data-th="Quantity" class="quantity-input">
                    <button class="quantity-btn decreaseValue">-</button>
                    <input class="quantity-field cart_update" type="number" min="1" max="{{ $availableQuantity }}" value="{{ $item->quantity }}">
                    <button class="quantity-btn increaseValue">+</button>
                </td>

                <td data-th="" class="text-center">
                    <strong>{{ number_format($item->giakhuyenmai * $item->quantity, 0, ',', '.') }}₫</strong>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="7" class="text-center">
                    <div style="padding: 50px;">
                        <i class="fas fa-shopping-cart" style="font-size: 48px; color: #ccc;"></i>
                        <h4 class="mt-3">Giỏ hàng trống</h4>
                        <p class="text-muted">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                        <a href="{{ url('/') }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </td>
            </tr>
            @endif
        </tbody>
        @if($cartItems->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="7" class="text-right">
                    <h3 class="d-flex justify-content-end align-items-center">
                        Tổng thanh toán &nbsp;
                        <div class="text-danger" style="font-size: 40px; font-weight: bold;">
                            {{ number_format($total, 0, ',', '.') }}₫
                        </div>
                    </h3>
                </td>
            </tr>

            <tr>
                <td colspan="7" class="text-right">
                    <a href="{{ url('/') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                    <a href="{{ route('order_from_cart') }}" class="btn btn-success">
                        <i class="fas fa-credit-card"></i> Thanh toán
                    </a>
                </td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

<script type="text/javascript">
    document.querySelectorAll('.decreaseValue').forEach(decreaseValue => {
        decreaseValue.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('tr');
            const quantityInput = row.querySelector('.quantity-field');
            let value = parseInt(quantityInput.value, 10);
            if (value > 1) {
                value--;
                quantityInput.value = value;
                updateCart(row, value);
            }
        });
    });

    document.querySelectorAll('.increaseValue').forEach(increaseValue => {
        increaseValue.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('tr');
            const quantityInput = row.querySelector('.quantity-field');
            let value = parseInt(quantityInput.value, 10);
            const maxValue = parseInt(quantityInput.getAttribute('max'), 10);
            if (value < maxValue) {
                value++;
                quantityInput.value = value;
                updateCart(row, value);
            } else {
                alert('Số lượng sản phẩm không đủ!');
            }
        });
    });

    document.querySelectorAll('.cart_update').forEach(cart_update => {
        cart_update.addEventListener('change', function(e) {
            const row = this.closest('tr');
            const value = parseInt(this.value, 10);
            const maxValue = parseInt(this.getAttribute('max'), 10);
            if (value > 0 && value <= maxValue) {
                updateCart(row, value);
            } else {
                alert('Số lượng không hợp lệ!');
                this.value = Math.min(Math.max(1, value), maxValue);
            }
        });
    });

    document.querySelectorAll('.cart_remove').forEach(cart_remove => {
        cart_remove.addEventListener('click', function(e) {
            const row = this.closest('tr');
            if (confirm("Bạn có thật sự muốn xóa sản phẩm này khỏi giỏ hàng?")) {
                removeFromCart(row);
            }
        });
    });

    function updateCart(row, quantity) {
        const id = row.getAttribute('data-id');
        $.ajax({
            url: "{{ route('update_cart') }}",
            method: "PATCH",
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                quantity: quantity
            },
            success: function(response) {
                window.location.reload();
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert(xhr.responseJSON.error);
            }
        });
    }

    function removeFromCart(row) {
        const id = row.getAttribute('data-id');
        const khachhang_id = "{{ $khachhang->id_kh ?? 'null' }}";

        $.ajax({
            url: "{{ route('remove_from_cart') }}",
            method: "DELETE",
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                khachhang_id: khachhang_id
            },
            success: function(response) {
                if (response.success) {
                    alert(response.success);
                    window.location.reload();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert(xhr.responseJSON.error);
            }
        });
    }
</script>

@endsection