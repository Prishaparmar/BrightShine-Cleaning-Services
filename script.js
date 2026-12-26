 
    const serviceMap = {
      'Room Cleaning':     'Room Cleaning — ₹500',
      '1BHK Cleaning':    '1BHK Cleaning — ₹2,000',
      '2BHK Cleaning':    '2BHK Cleaning — ₹3,000',
      'Kitchen Cleaning': 'Kitchen Cleaning — ₹1,200',
      'Bathroom Cleaning':'Bathroom Cleaning — ₹600',
      'Sofa Cleaning':    'Sofa Cleaning — ₹1,000',
    };

    function openModal(service) {
      document.getElementById('modalOverlay').classList.add('open');
      if (service && serviceMap[service]) {
        document.getElementById('f-service').value = serviceMap[service];
      }
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('f-date').min = today;
    }

    function closeModal() {
      document.getElementById('modalOverlay').classList.remove('open');
    }

    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 3200);
    }

    function submitBooking() {
      const name    = document.getElementById('f-name').value.trim();
      const email   = document.getElementById('f-email').value.trim();
      const phone   = document.getElementById('f-phone').value.trim();
      const service = document.getElementById('f-service').value;
      const date    = document.getElementById('f-date').value;
      const time    = document.getElementById('f-time').value;
      const address = document.getElementById('f-address').value.trim();

      if (!name || !email || !phone || !service || !date || !time || !address) {
        showToast('⚠ Please fill in all required fields');
        return;
      }

      const list = document.getElementById('bookingList');
      list.querySelectorAll('.empty-state').forEach(e => e.remove());

      const d = new Date(date);
      const dateStr = d.toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
      const [h, m] = time.split(':');
      const hr = parseInt(h);
      const timeStr = (hr > 12 ? hr - 12 : hr || 12) + ':' + m + (hr >= 12 ? ' PM' : ' AM');

      const item = document.createElement('div');
      item.className = 'booking-item';
      const svcShort = service.split(' —')[0];
      item.innerHTML =
        '<div class="booking-badge">' + svcShort + '</div>' +
        '<div class="booking-details">' +
          '<strong>' + name + '</strong> · ' + dateStr + ' at ' + timeStr + '<br>' +
          phone + ' · ' + email + '<br>' +
          address +
        '</div>' +
        '<div class="booking-status">Confirmed</div>';

      list.appendChild(item);
      localStorage.setItem("bookings", list.innerHTML);
      showToast('✓ Booking confirmed for ' + name + '!');
      closeModal();

      ['f-name','f-email','f-phone','f-date','f-time','f-address','f-notes']
        .forEach(id => { document.getElementById(id).value = ''; });
      document.getElementById('f-service').value = '';

      setTimeout(() => {
        document.getElementById('bookings').scrollIntoView({ behavior: 'smooth' });
      }, 600);
    }

    // Close modal on overlay click
    document.getElementById('modalOverlay').addEventListener('click', function(e) {
      if (e.target === this) closeModal();
    });
  
let authMode = "login";
window.onload = function () {
  updateUserUI();

  const saved = localStorage.getItem("bookings");
  if (saved) {
    document.getElementById("bookingList").innerHTML = saved;
  }
};
function openAuth(mode) {
  authMode = mode;
  document.getElementById("authModal").classList.add("open");
  document.getElementById("authTitle").innerText =
    mode === "login" ? "Login" : "Register";

  document.getElementById("nameRow").style.display =
    mode === "register" ? "block" : "none";
}

function closeAuth() {
  document.getElementById("authModal").classList.remove("open");
}

function handleAuth() {
  const email = document.getElementById("auth-email").value;
  const password = document.getElementById("auth-password").value;
  const name = document.getElementById("auth-name").value;
 
  if (!email ||!password || (authMode === "register" && !name)) { 
    alert("Fill all fields");
    return;
  }

  let users = JSON.parse(localStorage.getItem("users")) || [];

  if (authMode === "register") {
    users.push({ email, password, name });
    localStorage.setItem("users", JSON.stringify(users));

    localStorage.setItem("loggedIn", "true");
    localStorage.setItem("userName", name);

    alert("Registered successfully!");
  } else {
    const user = users.find(
      u => u.email === email && u.password === password
    );

    if (user) {
      localStorage.setItem("loggedIn", "true");
      localStorage.setItem("userName", user.name);

      alert("Login successful!");
    } else {
      alert("Invalid credentials");
      return;
    }
  }

  closeAuth();
  updateUserUI();
}
function updateUserUI() {
  const loggedIn = localStorage.getItem("loggedIn");
  const name = localStorage.getItem("userName");

  const authButtons = document.getElementById("authButtons");

  if (loggedIn === "true") {
    authButtons.innerHTML =
      `Welcome back, <b>${name}</b> 👋 
       <button onclick="logout()" class="btn-outline" style="margin-left:10px;">Logout</button>`;
  } else {
    authButtons.innerHTML =
      `<button class="btn-outline" onclick="openAuth('login')">Login</button>
       <button class="btn-primary" onclick="openAuth('register')">Register</button>`;
  }
}
function logout()  
{ 
  localStorage.removeItem("loggedIn"); 
  localStorage.removeItem("userName"); 
  localStorage.removeItem("bookings"); 

  const bookingList = document.getElementById("bookingList");

  bookingList.innerHTML = `
    <div class="empty-state"> 
      <div class="empty-icon">📋</div> 
      <div>No bookings yet. Use "Book Now" to get started.</div> 
    </div>
  `; 

  updateUserUI(); 
}

