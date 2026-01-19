const API = "../api";
let dataBuku = [];

/* ================= LOGIN ================= */
function login() {
  fetch(API + "/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      username: username.value,
      password: password.value,
    }),
  })
    .then((r) => r.json())
    .then((d) => {
      if (d.token) {
        localStorage.setItem("token", d.token);
        localStorage.setItem("role", d.role);
        window.location = "dashboard.html";
      } else {
        msg.innerText = d.error || "Login gagal";
      }
    });
}

/* ================= CEK LOGIN ================= */
function cekLogin() {
  const token = localStorage.getItem("token");
  const role = localStorage.getItem("role");

  if (!token) {
    window.location = "login.html";
    return;
  }

  document.getElementById("userInfo").innerText = "role : " + role;

  // ❌ form tambah jangan auto muncul
  document.getElementById("formAdmin").style.display = "none";
  document.getElementById("formEdit").style.display = "none";
}

/* ================= LOGOUT ================= */
function logout() {
  localStorage.clear();
  window.location = "login.html";
}

/* ================= GET BUKU ================= */
function getBuku() {
  fetch(API + "/get_buku.php", {
    headers: {
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
  })
    .then((r) => r.json())
    .then((res) => {
      const data = res.produk || [];
      dataBuku = data;

      const bukuList = document.getElementById("bukuList");
      bukuList.innerHTML = "";

      const role = localStorage.getItem("role");

      data.forEach((b) => {
        let aksi = "";

        if (role === "admin" || role === "staff") {
          aksi += `<button onclick="tampilFormEdit(${b.id})">Edit</button> `;
        }

        if (role === "admin") {
          aksi += `<button class="btn-danger" onclick="hapusBuku(${b.id})">Hapus</button> `;
        }

        if (role === "customer") {
          aksi += `<button onclick="beliBuku(${b.id})">Beli</button>`;
        }

        if (role === "manajer") {
          aksi += `<span class="x-icon">X</span>`;
        }

        bukuList.innerHTML += `
          <tr>
            <td>${b.nama}</td>
            <td>${b.harga}</td>
            <td>${b.stok}</td>
            <td>${aksi}</td>
          </tr>
        `;
      });
    })
    .catch(() => alert("Gagal mengambil data buku"));
}

/* ================= TOGGLE FORM TAMBAH ================= */
function toggleFormTambah() {
  const formTambah = document.getElementById("formAdmin");
  const formEdit = document.getElementById("formEdit");

  if (formTambah.style.display === "block") {
    formTambah.style.display = "none";
  } else {
    formTambah.style.display = "block";
    formEdit.style.display = "none";
  }
}

/* ================= TAMBAH BUKU ================= */
function tambahBuku() {
  const nama = document.getElementById("nama").value;
  const harga = document.getElementById("harga").value;
  const stok = document.getElementById("stok").value;

  if (!nama || !harga || !stok) {
    alert("Semua field wajib diisi");
    return;
  }

  fetch(API + "/post_buku.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
    body: JSON.stringify({
      nama,
      harga: Number(harga),
      stok: Number(stok),
    }),
  })
    .then((r) => r.json())
    .then((d) => {
      alert(d.message || d.error);
      document.getElementById("formAdmin").style.display = "none";
      document.getElementById("nama").value = "";
      document.getElementById("harga").value = "";
      document.getElementById("stok").value = "";
      getBuku();
    });
}

/* ================= TAMPIL FORM EDIT ================= */
function tampilFormEdit(id) {
  const buku = dataBuku.find((b) => b.id == id);
  if (!buku) return;

  document.getElementById("edit_id").value = buku.id;
  document.getElementById("edit_nama").value = buku.nama;
  document.getElementById("edit_harga").value = buku.harga;
  document.getElementById("edit_stok").value = buku.stok;

  document.getElementById("editMsg").innerText = "";
  document.getElementById("formEdit").style.display = "block";
  document.getElementById("formAdmin").style.display = "none";
}

/* ================= UPDATE BUKU ================= */
function updateBuku() {
  const id = document.getElementById("edit_id").value;
  const nama = document.getElementById("edit_nama").value;
  const harga = document.getElementById("edit_harga").value;
  const stok = document.getElementById("edit_stok").value;
  const editMsg = document.getElementById("editMsg");

  if (!nama || !harga || !stok) {
    editMsg.innerText = "Semua field wajib diisi";
    editMsg.style.color = "red";
    return;
  }

  fetch(API + "/put_buku.php", {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
    body: JSON.stringify({
      id,
      nama,
      harga: Number(harga),
      stok: Number(stok),
    }),
  })
    .then((r) => r.json())
    .then((d) => {
      editMsg.innerText = d.message || "Berhasil diupdate";
      editMsg.style.color = "green";
      getBuku();
      setTimeout(batalEdit, 700);
    });
}

/* ================= BATAL EDIT ================= */
function batalEdit() {
  document.getElementById("formEdit").style.display = "none";
  document.getElementById("editMsg").innerText = "";
}

/* ================= BELI BUKU ================= */
function beliBuku(id) {
  const buku = dataBuku.find((b) => b.id == id);
  if (!buku || buku.stok <= 0) {
    alert("Stok habis");
    return;
  }

  if (!confirm(`Beli buku:\n${buku.nama}\nHarga: ${buku.harga}`)) return;

  fetch(API + "/put_buku.php", {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
    body: JSON.stringify({
      id: buku.id,
      stok: buku.stok - 1,
    }),
  })
    .then((r) => r.json())
    .then((d) => {
      alert(d.message);
      getBuku();
    });
}

/* ================= HAPUS BUKU ================= */
function hapusBuku(id) {
  if (!confirm("Yakin hapus buku ini?")) return;

  fetch(API + "/delete_buku.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
    body: JSON.stringify({ id }),
  })
    .then((r) => r.json())
    .then((d) => {
      alert(d.message || d.error);
      getBuku();
    });
}
