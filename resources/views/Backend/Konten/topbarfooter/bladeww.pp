
  styles: {
    copyright: {
      text: "Steven",
      use_gradient: true,
      gradient_start: "#ff0000",
      gradient_end: "#00aaff",
      gradient_direction: "to right",
      font_size: 18,
      bold: true,
      font_family: "Poppins"
    },
    designby: {
      text: "Steven",
      use_gradient: false,
      color: "#00aaff",
      font_size: 16,
      bold: false,
      font_family: "Poppins"
    }
  },

  custom_texts: [
    {
      content: "awdawdwadwwadwadawawda",
      font_size: 32,
      bold: true,
      color: "#000000",
      font_family: "ABeeZee",
      order: 1
    }
  ],

  links: [
    {
      label: "Google",
      url: "https://google.com",
      gradient_css: "linear-gradient(135deg,#4285F4,#0F9D58)",
      order: 1
    }
  ]




      {{-- <script>
            //untuk panggil live preview copyright
            document.addEventListener("DOMContentLoaded", function() {

                const copyright = @json($websiteSetting->copyright);

                if (copyright) {
                    document.getElementById("previewText").innerHTML = copyright;
                    document.getElementById("footerResult").value = copyright;
                }

            });

            document.addEventListener('DOMContentLoaded', () => {
                const imageMeta = @json($imageMeta);

                if (imageMeta) {
                    showInlineAboutPreview(imageMeta);
                }
            });
        </script> --}}



           {{-- <script>
            const container = document.getElementById("textContainer");
            const previewText = document.getElementById("previewText");
            const hiddenInput = document.getElementById("footerResult");

            let textarea = null;

            /* ================= UPDATE PREVIEW ================= */
            function updatePreview() {
                if (!textarea) {
                    previewText.innerHTML = "";
                    hiddenInput.value = "";
                    return;
                }

                const style = textarea.style.cssText;
                const value = textarea.value.replace(/\n/g, "<br>");

                const html = `<div style="${style}">${value}</div>`;
                previewText.innerHTML = html;

                // kirim ke database
                hiddenInput.value = html;
            }

            /* ================= TAMBAH ================= */
            document.getElementById("addText").onclick = () => {
                if (textarea) return;

                textarea = document.createElement("textarea");
                textarea.placeholder = "Ketik judul disini...";
                container.appendChild(textarea);

                textarea.addEventListener("input", updatePreview);
            };

            /* ================= HAPUS ================= */
            document.getElementById("removeText").onclick = () => {
                if (!textarea) return;
                textarea.remove();
                textarea = null;
                updatePreview();
            };

            /* ================= BOLD ================= */
            document.getElementById("boldBtn").onclick = () => {
                if (!textarea) return;
                textarea.style.fontWeight =
                    textarea.style.fontWeight === "bold" ? "normal" : "bold";
                updatePreview();
            };

            /* ================= FONT SIZE SLIDER ================= */
            const sizeSlider = document.getElementById("fontSize");
            const sizeValue = document.getElementById("fontSizeValue");

            sizeSlider.oninput = (e) => {
                const val = e.target.value + "px";
                sizeValue.innerText = val;
                if (!textarea) return;
                textarea.style.fontSize = val;
                updatePreview();
            };

            /* ================= FONT COLOR ================= */
            document.getElementById("fontColor").oninput = (e) => {
                if (!textarea) return;
                textarea.style.color = e.target.value;
                updatePreview();
            };

            /* ================= HELPER FONT API ================= */
            async function loadFonts() {
                try {
                    const res = await fetch(
                        "https://www.googleapis.com/webfonts/v1/webfonts?key=AIzaSyDtrDx7-HW3Io96iRYqcAOFaU4uHdeOBY0"
                    );
                    const data = await res.json();

                    const select = document.getElementById("fontFamily");
                    select.innerHTML = "";

                    data.items.slice(0, 50).forEach(font => {
                        const opt = document.createElement("option");
                        opt.value = font.family;
                        opt.innerText = font.family;
                        select.appendChild(opt);
                    });

                } catch (err) {
                    console.log("Font API gagal, fallback");
                    const fallback = ["Poppins", "Arial", "Georgia", "Times New Roman"];
                    const select = document.getElementById("fontFamily");
                    select.innerHTML = "";
                    fallback.forEach(f => {
                        const opt = document.createElement("option");
                        opt.value = f;
                        opt.innerText = f;
                        select.appendChild(opt);
                    });
                }
            }
            loadFonts();

            /* ================= APPLY FONT ================= */
            document.getElementById("fontFamily").onchange = (e) => {
                if (!textarea) return;

                textarea.style.fontFamily = e.target.value;

                const link = document.createElement("link");
                link.href =
                    `https://fonts.googleapis.com/css2?family=${e.target.value.replace(/ /g,"+")}:wght@400;700&display=swap`;
                link.rel = "stylesheet";
                document.head.appendChild(link);

                updatePreview();
            };
        </script> --}}




        kodingan yang benar
        
            async function saveFooter() {
                try {
                    const currentYear = new Date().getFullYear();
                    const baseText = `Copyright © ${currentYear} __NAME1__. Design By __NAME2__`;

                    let segments = [];
                    let customTexts = [];
                    let links = [];

                    const textareas = document.querySelectorAll("#textContainer textarea");

                    if (!textareas.length) {
                        // default segments
                        segments = [{
                                key: "NAME1",
                                text: "Steven",
                                color: "#000000",
                                font_size: 18,
                                bold: true,
                                gradient_start: null,
                                gradient_end: null,
                                gradient_direction: null,
                                sort_order: 1
                            },
                            {
                                key: "NAME2",
                                text: "Steven",
                                color: null,
                                font_size: 18,
                                bold: true,
                                gradient_start: "#000000",
                                gradient_end: "#ffffff",
                                gradient_direction: "to right",
                                sort_order: 2
                            }
                        ];
                    } else {
                        textareas.forEach((txt, index) => {
                            if (!txt.value.trim()) return;

                            const obj = {
                                text: txt.value.trim(),
                                font_size: parseInt(txt.style.fontSize) || 16,
                                color: txt.style.color || null,
                                bold: txt.style.fontWeight === "bold",
                                gradient_start: txt.dataset.gradStart || null,
                                gradient_end: txt.dataset.gradEnd || null,
                                gradient_direction: txt.dataset.gradDir || null,
                                sort_order: index + 1
                            };

                            if (txt.dataset.isCustom === "1") {
                                customTexts.push(obj);
                            } else {
                                obj.key = txt.dataset.key || `SEGMENT${index + 1}`;
                                segments.push(obj);
                            }
                        });
                    }

                    // ============================
                    // 🔥 FIX GRADIENT STYLE 1 & 2
                    // ============================
                    if (segments.length > 0) {
                        const isGradient1 = document.getElementById('useGradient1').value === '1';
                        segments[0].use_gradient = isGradient1;

                        if (isGradient1) {
                            segments[0].gradient_start = document.getElementById('gradStart1')?.value || null;
                            segments[0].gradient_end = document.getElementById('gradEnd1')?.value || null;
                            segments[0].gradient_direction = document.getElementById('gradDir1')?.value || "to right";
                            segments[0].color = null;
                        } else {
                            segments[0].color = document.getElementById('colorPicker1')?.value || "#000000";
                            segments[0].gradient_start = null;
                            segments[0].gradient_end = null;
                            segments[0].gradient_direction = null;
                        }
                    }

                    if (segments.length > 1) {
                        const isGradient2 = document.getElementById('useGradient2').value === '1';
                        segments[1].use_gradient = isGradient2;

                        if (isGradient2) {
                            segments[1].gradient_start = document.getElementById('gradStart2')?.value || null;
                            segments[1].gradient_end = document.getElementById('gradEnd2')?.value || null;
                            segments[1].gradient_direction = document.getElementById('gradDir2')?.value || "to right";
                            segments[1].color = null;
                        } else {
                            segments[1].color = document.getElementById('colorPicker2')?.value || "#000000";
                            segments[1].gradient_start = null;
                            segments[1].gradient_end = null;
                            segments[1].gradient_direction = null;
                        }
                    }
                    // ============================

                    document.querySelectorAll("#linkList li").forEach((li, index) => {
                        links.push({
                            label: li.dataset.label,
                            url: li.dataset.url,
                            gradient_css: li.dataset.bg || null,
                            bg_color: null,
                            sort_order: index + 1
                        });
                    });

                    let image = null;
                    // 🔴 VALIDASI SAAT SUBMIT

                    // ✅ deklarasi dulu
                    const files = Object.values(uploadedFiles);

                    // 🔴 validasi size
                    if (files.length && files[0].file.size > 5 * 1024 * 1024) {
                        alert('Ukuran gambar maksimal 5MB');
                        resetUploader();
                        return;
                    }


                    if (uploadedFiles.size > 0) {
                        // Map.keys() → iterator, ambil pertama
                        const firstKey = uploadedFiles.keys().next().value;
                        image = uploadedFiles.get(firstKey).tempPath;
                    }

                    const payload = {
                        section: "footer",
                        footer_id: document.getElementById("footerResult")?.dataset.footerId || 1,
                        copyright: {
                            base_text: baseText,
                            segments: segments
                        },
                        custom_texts: customTexts,
                        links: links,
                        image: image
                    };

                    console.log("Payload siap insert/update DB:", payload);

                    const res = await fetch("/konten/websiteSetting", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        toastr.error(data.error ?? "Gagal simpan footer");
                        console.error(data);
                        return;
                    }

                    toastr.success("Footer berhasil disimpan 🔥");
                    uploadedFiles.clear();
                } catch (err) {
                    console.error(err);
                    toastr.error("Server error saat simpan footer");
                }
            }

            document.getElementById("simpanAccordion2").addEventListener("click", saveFooter);



  // // ================== TOGGLE GRADIENT BUTTON ==================
            // document.querySelectorAll(".gradientToggle").forEach(btn => {
            //     btn.addEventListener("click", function() {
            //         const i = parseInt(this.dataset.style, 10);
            //         useGradient[i] = !useGradient[i];

            //         document.getElementById(`singleWrap${i}`).style.display = useGradient[i] ? "none" : "block";
            //         document.getElementById(`gradientWrap${i}`).style.display = useGradient[i] ? "block" :
            //             "none";

            //         this.textContent = useGradient[i] ? "Gradient: ON" : "Gradient: OFF";

            //         updatePreview();
            //     });
            // });
            // ================== TOGGLE GRADIENT BUTTON ==================
            // menyimpan state gradient untuk masing-masing style

            // document.querySelectorAll(".gradientToggle").forEach(button => {
            //     const styleNum = button.dataset.style; // '1' atau '2'

            //     // Inisialisasi state dari input hidden jika sudah ada
            //     const hiddenInput = document.getElementById('useGradient' + styleNum);
            //     useGradient[styleNum] = hiddenInput ? hiddenInput.value === '1' : false;

            //     // Set teks awal tombol sesuai state
            //     button.textContent = useGradient[styleNum] ? "Gradient: ON" : "Gradient: OFF";
            //     document.getElementById(`singleWrap${styleNum}`).style.display = useGradient[styleNum] ? "none" :
            //         "block";
            //     document.getElementById(`gradientWrap${styleNum}`).style.display = useGradient[styleNum] ? "block" :
            //         "none";

            //     // Event listener toggle
            //     button.addEventListener("click", () => {
            //         useGradient[styleNum] = !useGradient[styleNum];

            //         // Update display
            //         document.getElementById(`singleWrap${styleNum}`).style.display = useGradient[styleNum] ?
            //             "none" : "block";
            //         document.getElementById(`gradientWrap${styleNum}`).style.display = useGradient[styleNum] ?
            //             "block" : "none";

            //         // Update tombol
            //         button.textContent = useGradient[styleNum] ? "Gradient: ON" : "Gradient: OFF";

            //         // Update input hidden
            //         if (hiddenInput) hiddenInput.value = useGradient[styleNum] ? "1" : "0";

            //         // Optional: update preview langsung
            //         if (typeof updatePreview === "function") updatePreview();
            //     });
            // });


            // // ================== WEBSITE BUTTONS (BISA REBIND) ==================
            // function bindWebButtons() {
            //     document.querySelectorAll(".web-btn").forEach(btn => {
            //         btn.onclick = function() {
            //             let link = this.dataset.link;
            //             let label = this.dataset.label || getDomainLabel(link);

            //             let exist = [...document.querySelectorAll("#linkList li")]
            //                 .find(li => (li.dataset.url || li.innerText) === link);

            //             if (exist) {
            //                 exist.remove();
            //             } else {
            //                 let li = document.createElement("li");
            //                 li.className = "list-group-item";
            //                 li.innerText = link; // untuk sortable
            //                 li.dataset.url = link;
            //                 li.dataset.label = label;
            //                 document.getElementById("linkList").appendChild(li);
            //             }

            //             updatePreview();
            //         }
            //     });
            // }

            // bindWebButtons();