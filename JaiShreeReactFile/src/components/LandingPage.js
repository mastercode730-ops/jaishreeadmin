import React, { useEffect, useRef, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { ToastContainer, toast } from "react-toastify";
import "react-toastify/dist/ReactToastify.css";
import { FaBookmark, FaChevronLeft, FaChevronRight, FaDownload, FaStar, FaTimes } from "react-icons/fa";
import styles from "../assets/css/LandingPage.module.css";

const APK_URL = "/downloads/agni-baba.apk";
const APK_FILENAME = "Agni-Baba.apk";

function LandingPage() {
  const trackRef = useRef(null);
  const navigate = useNavigate();
  const [wishlisted, setWishlisted] = useState(false);
  const [deferredPrompt, setDeferredPrompt] = useState(null);
  const [isInstalled, setIsInstalled] = useState(false);
  const [installModalOpen, setInstallModalOpen] = useState(false);

  useEffect(() => {
    // Capture Chrome/Android native PWA install prompt (zero "harmful" warning)
    const handleBeforeInstallPrompt = (e) => {
      e.preventDefault();
      setDeferredPrompt(e);
    };
    const handleAppInstalled = () => {
      setIsInstalled(true);
      setDeferredPrompt(null);
      toast.success("AGNI BABA App installed successfully!", { position: "top-center" });
    };

    window.addEventListener("beforeinstallprompt", handleBeforeInstallPrompt);
    window.addEventListener("appinstalled", handleAppInstalled);

    if (window.matchMedia && window.matchMedia("(display-mode: standalone)").matches) {
      setIsInstalled(true);
    }

    return () => {
      window.removeEventListener("beforeinstallprompt", handleBeforeInstallPrompt);
      window.removeEventListener("appinstalled", handleAppInstalled);
    };
  }, []);

  const downloadApkDirect = () => {
    toast.info("Downloading Agni-Baba.apk — tap 'Download anyway' if prompted by Android.", {
      position: "top-center",
      autoClose: 4500,
    });
    const link = document.createElement("a");
    link.href = APK_URL;
    link.setAttribute("download", APK_FILENAME);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  const handleInstallClick = async (sourceLabel) => {
    if (sourceLabel === "wishlist") {
      setWishlisted(true);
    }

    // 1. If already installed as app, open directly
    if (isInstalled) {
      navigate("/login");
      return;
    }

    // 2. Best experience: trigger Chrome's native zero-warning Install App prompt
    if (deferredPrompt) {
      try {
        deferredPrompt.prompt();
        const choice = await deferredPrompt.userChoice;
        if (choice.outcome === "accepted") {
          setDeferredPrompt(null);
          return;
        }
      } catch {
        // fall through to modal
      }
    }

    // 3. Fallback: show clean zero-scare install modal (Add to Home Screen / Direct APK)
    setInstallModalOpen(true);
  };

  const scrollCarousel = (dir) => {
    if (!trackRef.current) return;
    trackRef.current.scrollBy({ left: dir * 240, behavior: "smooth" });
  };

  return (
    <div className={styles.page}>
      <ToastContainer />

      {/* Top Play Store Style Bar */}
      <header className={styles.topBar}>
        <div className={styles.playBrand}>
          <svg width="26" height="26" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M3.6 2.4c-.4.4-.6 1-.6 1.8v15.6c0 .8.2 1.4.6 1.8l.1.1 8.8-8.8v-.2L3.7 2.3l-.1.1z" />
            <path fill="#34A853" d="M15.4 15.8l-2.9-2.9v-.2l2.9-2.9.1.1 3.5 2c1 .6 1 1.5 0 2.1l-3.5 2-.1-.2z" />
            <path fill="#FBBC05" d="M15.5 15.7L12.5 12.7 3.6 21.6c.3.3.9.4 1.6 0l10.3-5.9z" />
            <path fill="#EA4335" d="M15.5 8.3L5.2 2.4c-.7-.4-1.3-.3-1.6 0l8.9 8.9 3-3z" />
          </svg>
          <span>Google Play</span>
        </div>

        <Link to="/login" className={styles.webLoginLink}>
          Open Web App
        </Link>
      </header>

      <main className={styles.container}>
        {/* Hero */}
        <section className={styles.hero}>
          <div className={styles.heroLeft}>
            <h1 className={styles.appTitle}>AGNI BABA</h1>
            <p className={styles.devName}>AGNI BABA Pvt Ltd</p>

            <div className={styles.statsRow}>
              <div className={styles.statItem}>
                <span className={styles.statTop}>
                  4.9 <FaStar size={12} color="#202124" />
                </span>
                <span className={styles.statSub}>5120 reviews</span>
              </div>
              <div className={styles.statItem}>
                <span className={styles.statTop}>18.45 MB</span>
                <span className={styles.statSub}>App size</span>
              </div>
              <div className={styles.statItem}>
                <span className={styles.statTop}>
                  <span className={styles.ageBadge}>4+</span>
                </span>
                <span className={styles.statSub}>Rated for 4+</span>
              </div>
              <div className={styles.statItem}>
                <span className={styles.statTop}>2M+</span>
                <span className={styles.statSub}>Downloads</span>
              </div>
            </div>

            <div className={styles.actionsRow}>
              <button
                type="button"
                className={styles.installBtn}
                onClick={() => handleInstallClick("install")}
              >
                {isInstalled ? "Open App" : "Install"}
              </button>

              <button
                type="button"
                className={styles.wishlistBtn}
                onClick={() => handleInstallClick("wishlist")}
              >
                <FaBookmark size={14} />
                <span>{wishlisted ? "Added to wishlist" : "Add to wishlist"}</span>
              </button>
            </div>
          </div>

          <div className={styles.heroRight}>
            <div className={styles.logoCard}>
              <img
                src="/agni-baba-logo.png"
                alt="AGNI BABA Logo"
                className={styles.logoImg}
              />
            </div>
          </div>
        </section>

        {/* Screenshots Carousel + Developer Contact */}
        <section className={styles.mainGrid}>
          <div className={styles.carouselWrap}>
            <button
              type="button"
              className={`${styles.carouselArrow} ${styles.arrowLeft}`}
              onClick={() => scrollCarousel(-1)}
              aria-label="Scroll left"
            >
              <FaChevronLeft />
            </button>

            <div className={styles.carouselTrack} ref={trackRef}>
              {/* Slide 1: Home / Live Markets */}
              <div className={styles.shotCard} onClick={() => handleInstallClick("preview")}>
                <div className={styles.shotHeader}>
                  <span>AGNI BABA</span>
                  <span>₹520</span>
                </div>
                <div className={styles.shotBody}>
                  <div className={styles.shotBanner}>
                    <div className={styles.shotBannerTitle}>भरोसेमंद मटका • JODI RATE 980</div>
                    <div style={{ fontSize: 8, color: "#cbd5e1", marginTop: 2 }}>Fastest Result &amp; Instant Payout</div>
                  </div>
                  <div className={styles.shotBtnRow}>
                    <div className={styles.shotMiniBtn} style={{ background: "#25d366" }}>WHATSAPP</div>
                    <div className={styles.shotMiniBtn} style={{ background: "#ffc107", color: "#000" }}>ADD FUND</div>
                    <div className={styles.shotMiniBtn} style={{ background: "#dc3545" }}>WITHDRAW</div>
                  </div>
                  {["DESAWAR", "FARIDABAD", "SHREE GANESH"].map((m) => (
                    <div key={m} className={styles.shotMarketRow}>
                      <div>
                        <div style={{ fontWeight: 700, color: "#ffc107", fontSize: 9 }}>{m}</div>
                        <div style={{ fontSize: 7, color: "#94a3b8" }}>09:00 AM - 05:50 PM</div>
                      </div>
                      <span style={{ background: "#28a745", color: "#fff", padding: "3px 7px", borderRadius: 4, fontSize: 8, fontWeight: 700 }}>
                        PLAY
                      </span>
                    </div>
                  ))}
                </div>
              </div>

              {/* Slide 2: Jodi Grid */}
              <div className={styles.shotCard} onClick={() => handleInstallClick("preview")}>
                <div className={styles.shotHeader}>
                  <span>DESAWAR</span>
                  <span>04:18:18</span>
                </div>
                <div className={styles.shotBody}>
                  <div style={{ background: "#dc3545", textAlign: "center", padding: 4, borderRadius: 4, fontSize: 8, fontWeight: 700 }}>
                    JODI • CROSSING • COPY PASTE
                  </div>
                  <div className={styles.shotGrid}>
                    {Array.from({ length: 35 }, (_, i) => (
                      <div key={i} className={styles.shotCell}>
                        {String(i + 1).padStart(2, "0")}
                      </div>
                    ))}
                  </div>
                </div>
              </div>

              {/* Slide 3: Crossing */}
              <div className={styles.shotCard} onClick={() => handleInstallClick("preview")}>
                <div className={styles.shotHeader}>
                  <span>CROSSING</span>
                  <span>04:18:09</span>
                </div>
                <div className={styles.shotBody} style={{ gap: 10, paddingTop: 14 }}>
                  <div className={styles.shotInputMock}>Enter Crossing Digits (e.g. 1234)</div>
                  <div className={styles.shotInputMock}>Enter Amount (₹)</div>
                  <div className={styles.shotGreenBtn}>ADD BET</div>
                  <div style={{ marginTop: "auto", background: "#111", borderTop: "1px solid #ffc107", padding: 8, display: "flex", justifyContent: "space-between", fontWeight: 700 }}>
                    <span>Total: ₹400</span>
                    <span style={{ color: "#ffc107" }}>PLAY</span>
                  </div>
                </div>
              </div>

              {/* Slide 4: Copy Paste */}
              <div className={styles.shotCard} onClick={() => handleInstallClick("preview")}>
                <div className={styles.shotHeader}>
                  <span>COPY PASTE</span>
                  <span>04:18:15</span>
                </div>
                <div className={styles.shotBody} style={{ gap: 10, paddingTop: 14 }}>
                  <div className={styles.shotInputMock}>Enter Digit Pairs (123456)</div>
                  <div className={styles.shotInputMock}>Enter Amount (₹)</div>
                  <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", gap: 6, fontSize: 9 }}>
                    <span style={{ whiteSpace: "nowrap" }}>☑ With Palti</span>
                    <span style={{ background: "#25d366", color: "#fff", padding: "4px 7px", borderRadius: 4, fontWeight: 700, fontSize: 8, whiteSpace: "nowrap" }}>WA Paste</span>
                  </div>
                  <div className={styles.shotGreenBtn}>ADD BET</div>
                </div>
              </div>

              {/* Slide 5: History */}
              <div className={styles.shotCard} onClick={() => handleInstallClick("preview")}>
                <div className={styles.shotHeader}>
                  <span>ALL HISTORY</span>
                  <span>PASSBOOK</span>
                </div>
                <div className={styles.shotBody}>
                  {[
                    { t: "DESAWAR Winning", amt: "+₹490", c: "#22c55e" },
                    { t: "FARIDABAD - Jodi 47", amt: "-₹50", c: "#ef4444" },
                    { t: "GALI - Ander H 05", amt: "-₹20", c: "#ef4444" },
                    { t: "Deposit Accepted", amt: "+₹1000", c: "#22c55e" },
                    { t: "SHREE GANESH - Jodi 19", amt: "-₹30", c: "#ef4444" },
                  ].map((item, idx) => (
                    <div key={idx} className={styles.shotHistoryRow}>
                      <div>
                        <div style={{ fontWeight: 700 }}>{item.t}</div>
                        <div style={{ fontSize: 7, color: "#94a3b8" }}>Today • Verified</div>
                      </div>
                      <span style={{ color: item.c, fontWeight: 800 }}>{item.amt}</span>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            <button
              type="button"
              className={`${styles.carouselArrow} ${styles.arrowRight}`}
              onClick={() => scrollCarousel(1)}
              aria-label="Scroll right"
            >
              <FaChevronRight />
            </button>
          </div>

          {/* Developer Contact */}
          <aside className={styles.devSection}>
            <h2 className={styles.devHeading}>Developer Contact</h2>

            <div className={styles.devItem}>
              <p className={styles.devLabel}>Email</p>
              <p className={styles.devValue}>support@agnibabamatka.com</p>
            </div>

            <div className={styles.devItem}>
              <p className={styles.devLabel}>Privacy Policy</p>
              <p className={styles.devValue}>support@agnibabamatka.com</p>
            </div>

            <div className={styles.devItem}>
              <p className={styles.devLabel}>Contact Information</p>
              <p className={styles.devValue}>+91 9999999999</p>
            </div>
          </aside>
        </section>

        {/* About This App */}
        <section className={styles.aboutSection}>
          <h2 className={styles.aboutHeading}>About this app</h2>
          <p className={styles.aboutText}>
            AGNI BABA is India&apos;s fast and trusted online matka gaming &amp; live results app featuring
            Jodi, Haruf, Crossing, and Copy-Paste with WhatsApp bet import, instant QR/UPI deposits,
            fast bank &amp; UPI withdrawals, live result charts, and 24×7 WhatsApp &amp; Telegram support.
          </p>
        </section>
      </main>

      {/* Clean Install Guide Modal (fallback when browser doesn't auto-prompt) */}
      {installModalOpen && (
        <div
          className={styles.modalBackdrop}
          onClick={() => setInstallModalOpen(false)}
        >
          <div className={styles.modalCard} onClick={(e) => e.stopPropagation()}>
            <button
              type="button"
              className={styles.modalClose}
              onClick={() => setInstallModalOpen(false)}
              aria-label="Close"
            >
              <FaTimes />
            </button>

            <div className={styles.modalHeader}>
              <img src="/agni-baba-logo.png" alt="AGNI BABA" className={styles.modalLogo} />
              <div>
                <h3 className={styles.modalTitle}>Install AGNI BABA App</h3>
                <p className={styles.modalSub}>100% Safe &amp; Official App</p>
              </div>
            </div>

            <div className={styles.modalOptionBox}>
              <p className={styles.modalOptionTitle}>Option 1: Instant Install (Recommended — No Warning)</p>
              <p className={styles.modalOptionText}>
                Tap your browser menu (<strong>⋮</strong> or <strong>Share</strong>) → tap{" "}
                <strong>&ldquo;Install app&rdquo;</strong> or <strong>&ldquo;Add to Home screen&rdquo;</strong>.
              </p>
              <button
                type="button"
                className={styles.modalPrimaryBtn}
                onClick={() => navigate("/login")}
              >
                Open App Immediately
              </button>
            </div>

            <div className={styles.modalOptionBox}>
              <p className={styles.modalOptionTitle}>Option 2: Direct Android APK</p>
              <p className={styles.modalOptionText}>
                Android shows a standard confirmation for non-Play-Store APKs. Just tap{" "}
                <strong>&ldquo;Download anyway&rdquo;</strong> → open <strong>Agni-Baba.apk</strong> → tap{" "}
                <strong>Install</strong>.
              </p>
              <button
                type="button"
                className={styles.modalApkBtn}
                onClick={() => {
                  setInstallModalOpen(false);
                  downloadApkDirect();
                }}
              >
                <FaDownload size={13} /> Download Agni-Baba.apk
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

export default LandingPage;
