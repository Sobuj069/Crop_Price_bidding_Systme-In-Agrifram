<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriFarm </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-color: #4CAF50;
            --primary-hover: #3e8e41;
            --sidebar-width: 280px;
            --sidebar-bg: #2c3e50;
            --sidebar-text: #ecf0f1;
            --sidebar-active: #34495e;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: var(--transition);
            z-index: 1000;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-menu {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px 0;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .nav-link {
            color: var(--sidebar-text);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 0;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        
        .nav-link:hover, .nav-link.active {
            background: var(--sidebar-active);
            color: white;
        }
        
        .nav-link i {
            margin-right: 10px;
            width: 24px;
            text-align: center;
        }
        
        .badge-notification {
            margin-left: auto;
            background-color: #e74c3c;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: var(--transition);
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            margin-bottom: 20px;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .product-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary-color);
            color: white;
        }
        
        .bid-count {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .btn-bid {
            background: var(--primary-color);
            border: none;
        }
        
        .btn-bid:hover {
            background: var(--primary-hover);
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 992px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
            }
        }
        
        /* Dark Mode Toggle */
        .dark-mode {
            --sidebar-bg: #1a1a1a;
            --sidebar-text: #e0e0e0;
            --sidebar-active: #333;
            background-color: #121212;
            color: #e0e0e0;
        }
        
        .dark-mode .top-navbar,
        .dark-mode .card,
        .dark-mode .product-card {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        
        .dark-mode .card {
            border-color: #333;
        }
        
        .dark-mode .text-muted {
            color: #aaa !important;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
     <div class="mb-3 d-flex align-items-center justify-content-center">
    <img src="{{ asset('images/Group.png') }}" alt="AgriFarm Logo" style="height: 40px; margin-right: 10px;">
    <h4 class="mb-0">AgriFarm</h4>
</div>


            <p class="mb-0 text-center text-muted">Buyer Dashboard</p>
        </div>
        
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('communication.index') }}">
                        <i class="fas fa-comments"></i>
                        Messages
                        @php
                            use App\Models\Message;
                            $unreadCount = 0;
                            if (auth()->check()) {
                                $unreadCount = Message::where('receiver_id', auth()->id())
                                                ->where('is_read', false)
                                                ->count();
                            }
                        @endphp
                        @if($unreadCount > 0)
                            <span class="badge rounded-pill badge-notification">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        <i class="fas fa-shopping-basket"></i>
                        My Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.bidStore') }}">
                        <i class="fas fa-gavel"></i>
                        Bid Store
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-clipboard-list"></i>
                        Orders
                        <span class="badge rounded-pill badge-notification">3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('payment.form') }}">
                        <i class="fas fa-money-bill-wave"></i>
                        Payments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog"></i>
                        Settings
                    </a>
                </li>
                 <li class="nav-item" >
                        <a class="nav-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
            </ul>
        </div>
        
        <div class="sidebar-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="darkModeToggle">
                    <label class="form-check-label" for="darkModeToggle">Dark Mode</label>
                </div>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="mb-4 rounded top-navbar">
            <button class="btn btn-outline-secondary sidebar-toggle d-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <h5 class="mb-0 d-none d-md-block">Available Products</h5>
            
            <div class="user-profile">
                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div>
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <div class="small text-muted">Farmer</div>
                </div>
            </div>
        </div>
        
        <!-- Product Grid -->
        <div class="container-fluid">
            <div class="row">
                @foreach($products as $product)
                    @php
                        $highestBid = $product->bids->sortByDesc('bid_amount')->first();
                        $timeLeft = now()->diffInHours($product->end_time);
                    @endphp
                    
                    <div class="mb-4 col-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="card product-card">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product-img" alt="{{ $product->name }}">
                            @else
                                <img src="https://via.placeholder.com/300x200?text=No+Image" class="product-img" alt="No Image">
                            @endif
                            
                            @if($timeLeft < 24)
                                <span class="badge product-badge">Ending Soon</span>
                            @endif
                            
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                                
                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="h4">${{ $product->current_price }}</span>
                                        @if($highestBid)
                                            <span class="text-success small ms-2">(Highest: ${{ $highestBid->bid_amount }})</span>
                                        @endif
                                    </div>
                                    <span class="bid-count">{{ $product->bids->count() }} bids</span>
                                </div>
                                
                                <div class="mb-3 progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: {{ min(100, ($product->bids->count() / 10) * 100) }}%"></div>
                                </div>
                                
                                <div class="mb-3 d-flex justify-content-between small text-muted">
                                    <span><i class="far fa-clock me-1"></i> Ends in {{ $timeLeft }} hours</span>
                                    <span><i class="fas fa-weight-hanging me-1"></i> {{ $product->quantity }} kg</span>
                                </div>
                                
                                <div class="gap-2 d-grid">
                                    <a href="{{ route('products.buyerView', $product->id) }}" class="btn btn-outline-primary">View Details</a>
                                    <button class="btn btn-bid" data-bs-toggle="modal" data-bs-target="#bidModal{{ $product->id }}">
                                        Place Bid
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bid Modal -->
                    <div class="modal fade" id="bidModal{{ $product->id }}" tabindex="-1" aria-labelledby="bidModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="bidModalLabel">Place Bid for {{ $product->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('bids.store', $product->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="bidAmount" class="form-label">Your Bid Amount</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control" id="bidAmount" name="bid_amount" 
                                                       min="{{ $product->current_price + 1 }}" 
                                                       step="0.01" 
                                                       value="{{ $product->current_price + 1 }}" 
                                                       required>
                                            </div>
                                            <div class="form-text">Minimum bid: ${{ $product->current_price + 1 }}</div>
                                        </div>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Current highest bid: ${{ $highestBid ? $highestBid->bid_amount : $product->current_price }}
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Submit Bid</button>
                                    </div>
                                      <div class="text-center card-footer">
                                       <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">Bidder List</a>
                                 </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Dark mode toggle
        document.getElementById('darkModeToggle').addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            document.getElementById('sidebar').classList.toggle('dark-mode');
            document.getElementById('mainContent').classList.toggle('dark-mode');
            
            // Save preference to localStorage
            localStorage.setItem('darkMode', this.checked);
        });
        
        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.getElementById('darkModeToggle').checked = true;
            document.body.classList.add('dark-mode');
            document.getElementById('sidebar').classList.add('dark-mode');
            document.getElementById('mainContent').classList.add('dark-mode');
        }
        
        // Auto-update countdown timers
        function updateCountdowns() {
            document.querySelectorAll('.countdown').forEach(element => {
                const endTime = new Date(element.dataset.endtime).getTime();
                const now = new Date().getTime();
                const distance = endTime - now;
                
                if (distance < 0) {
                    element.textContent = 'Auction ended';
                    return;
                }
                
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                element.textContent = `Ends in ${Math.floor(hours)} hours`;
            });
        }
        
        // Update countdown every minute
        updateCountdowns();
        setInterval(updateCountdowns, 60000);
    </script>
</body>
</html>