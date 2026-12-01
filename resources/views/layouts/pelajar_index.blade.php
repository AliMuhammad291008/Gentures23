<section class="pelajar-section">
  <div class="glass-box-pelajar">
    
    <!-- Bagian Kiri: Teks dan Tombol (Logika Login Tetap Berjalan) -->
    <div class="teks-pelajar">
      <h2>Member of 23th Generation Al-Zaytun</h2>
      <p class="jumlah-angkatan">
        Total Angkatan: <strong>488 Pelajar</strong> <br>
        Banin: 260 | Banat: 228
      </p>
      
      @if (session()->has('no_id'))
        <a href="/pelajar" class="btn-selengkapnya">Tampilkan lebih banyak <i class="fa-solid fa-arrow-right"></i></a>
        @else
        <a href="/login" class="btn-selengkapnya">Login Untuk Melihat Lebih <i class="fa-solid fa-lock"></i></a>
        @endif
    </div>

    <!-- Bagian Kanan: Galeri Foto (Sekarang Terbuka untuk Umum) -->
    <div class="galeri-scroll">
      
      <div class="kartu-teman">
        <img src="{{ asset('img/pel_ibnu.webp') }}" alt="Ibnu Satria" loading="eager">
        <h4>Ibnu Satria</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_raissa.webp') }}" alt="Raissa Aulia" loading="eager">
        <h4>Raissa Aulia Salsabila</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_ihsansyatiri.webp') }}" alt="Ihsan Syatiri" loading="eager">
        <h4>Ihsan Syatiri Ahmad</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_gita.webp') }}" alt="Anggita Syahrani" loading="eager">
        <h4>Anggita Syahrani</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_rafa.webp') }}" alt="Rafa Adliansyah" loading="eager">
        <h4>Rafa Adliansyah Arizky</h4>
      </div>
      
      <div class="kartu-teman">
        <img src="{{ asset('img/pel_alya.webp') }}" alt="Alya Yasmin" loading="eager">
        <h4>Alya Yasmin</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_faiq.webp') }}" alt="Faiq Hauzan" loading="eager">
        <h4>Faiq Hauzan</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_dewi.webp') }}" alt="Dewi Sri Elmira" loading="eager">
        <h4>Dewi Sri Elmira</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_iqbal.webp') }}" alt="Iqbal Aranda" loading="eager">
        <h4>Iqbal Aranda</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_cinta.webp') }}" alt="Cinta Kenia Al Mukti" loading="eager">
        <h4>Cinta Kenia Al Mukti</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_addy.webp') }}" alt="Addy Birroka" loading="eager">
        <h4>Addy Birroka</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_chiesawa.webp') }}" alt="Chiesawa Nirwana" loading="eager">
        <h4>Chiesawa Nirwana</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_ahnaf.webp') }}" alt="Ahnaf Ramadhan" loading="eager">
        <h4>Ahnaf Ramadhan</h4>
      </div>

       <div class="kartu-teman">
        <img src="{{ asset('img/pel_rara.webp') }}" alt="Putri Mutiara" loading="eager">
        <h4>Putri Mutiara</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_dimas.webp') }}" alt="Dimas Maharanu Alfath" loading="eager">
        <h4>Dimas Maharanu Alfath</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_mj.webp') }}" alt="Almirah Miftahul Jannah" loading="eager">
        <h4>Almirah Miftahul Jannah</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_fatih.webp') }}" alt="Fatih Izzudin" loading="eager">
        <h4>Fatih Izzudin</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_raisaajeng.webp') }}" alt="Raisa Ajeng" loading="eager">
        <h4>Raisa Ajeng Filiana</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_abiidin.webp') }}" alt="Abi Diin" loading="eager">
        <h4>Muhammad F. Abi Diin</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_adiban.webp') }}" alt="Adiban Rizqi" loading="eager">
        <h4>Adiban Rizqi</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_musa.webp') }}" alt="Musa Nur Jihady" loading="lazy">
        <h4>Musa Nur Jihady</h4>
      </div>

      <div class="kartu-teman">
        <img src="{{ asset('img/pel_arifin.webp') }}" alt="Arifin Putra Pratama" loading="lazy">
        <h4>Arifin Putra Pratama</h4>
      </div>

    </div> <!-- Akhir dari galeri-scroll -->
  </div> <!-- Akhir dari glass-box-pelajar -->
</section>