<template>
  <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.15),_transparent_28%),linear-gradient(135deg,_#f7fbf6_0%,_#eef8ee_100%)] pt-24">
    <section class="relative overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/assets/images/landing.jpg')"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-[#0b2f12]/90 via-[#185126]/80 to-[#3a7f45]/60"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(255,255,255,0.16),_transparent_38%)]"></div>

      <div class="relative mx-auto flex min-h-[360px] max-w-7xl items-center px-6 py-24 lg:px-8">
        <div class="max-w-4xl rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md" data-aos="fade-up">
          <p class="mb-4 inline-flex rounded-full border border-emerald-200/40 bg-emerald-100/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-100">Support our mission</p>
          <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl">Your generosity helps rural communities grow food, dignity, and resilience.</h1>
          <p class="mt-5 max-w-3xl text-lg leading-8 text-emerald-50/90">Every contribution strengthens agroecological training, environmental restoration, and community-led change.</p>
        </div>
      </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
      <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="rounded-[2.25rem] border border-emerald-100 bg-white p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]" data-aos="fade-right">
          <h2 class="text-3xl font-semibold text-[#1f4d1f]">Choose an amount</h2>
          <p class="mt-3 text-lg text-gray-600">Your support helps us expand training, seed sovereignty work, and climate-smart solutions.</p>

          <div class="mt-8">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
              <button
                v-for="amount in predefinedAmounts"
                :key="amount"
                @click="selectAmount(amount)"
                :class="['rounded-2xl border-2 px-5 py-4 text-lg font-semibold transition duration-300', selectedAmount === amount ? 'border-[#22c55e] bg-[#22c55e] text-white shadow-lg' : 'border-emerald-200 bg-emerald-50 text-[#235620] hover:bg-emerald-100']"
              >
                ${{ amount }}
              </button>
            </div>

            <div class="mt-6">
              <label class="mb-3 block text-lg font-medium text-gray-700">Custom amount:</label>
              <input
                v-model="customAmount"
                type="number"
                min="1"
                step="0.01"
                placeholder="Enter amount (minimum $1)"
                class="w-full rounded-2xl border border-emerald-200 bg-[#f7fbf6] px-5 py-4 text-lg outline-none transition focus:border-[#235620] focus:bg-white"
                @input="handleCustomAmount"
              >
            </div>

            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-center" v-if="donationAmount > 0">
              <p class="text-lg text-gray-700">Selected amount: <span class="text-xl font-bold text-[#235620]">${{ donationAmount.toFixed(2) }}</span></p>
            </div>

            <div class="mt-8">
              <div v-if="!paypalLoaded" class="rounded-2xl border border-dashed border-emerald-200 bg-[#f7fbf6] py-8 text-center">
                <div class="mx-auto inline-block h-8 w-8 animate-spin rounded-full border-b-2 border-[#235620]"></div>
                <p class="mt-3 text-gray-600">Loading PayPal...</p>
              </div>
              <div id="paypal-button-container" class="mx-auto max-w-md"></div>
            </div>
          </div>
        </div>

        <div class="space-y-6" data-aos="fade-left">
          <div class="rounded-[2.25rem] border border-emerald-100 bg-gradient-to-br from-[#235620] to-[#3c8f49] p-8 text-white shadow-[0_20px_60px_rgba(17,24,39,0.06)]">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-200">Your impact</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
              <div class="rounded-2xl bg-white/10 p-4">
                <p class="text-2xl font-bold">$25</p>
                <p class="mt-2 text-sm text-emerald-50/90">Provides seeds for a small farm</p>
              </div>
              <div class="rounded-2xl bg-white/10 p-4">
                <p class="text-2xl font-bold">$50</p>
                <p class="mt-2 text-sm text-emerald-50/90">Funds training for one farmer</p>
              </div>
              <div class="rounded-2xl bg-white/10 p-4">
                <p class="text-2xl font-bold">$100</p>
                <p class="mt-2 text-sm text-emerald-50/90">Supports a community garden</p>
              </div>
            </div>
          </div>

          <div class="rounded-[2.25rem] border border-emerald-100 bg-[#f3fff4] p-8 shadow-[0_20px_60px_rgba(17,24,39,0.06)]">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Secure support</p>
            <p class="mt-3 text-lg leading-8 text-gray-700">Donations are processed securely through PayPal, and your support helps us reach more families with practical agroecological solutions.</p>
            <div class="mt-6 flex items-center gap-2 text-[#235620]">
              <i class="fas fa-lock"></i>
              <span class="font-semibold">Secure donation powered by PayPal</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import AOS from "aos";
import "aos/dist/aos.css";

export default {
  name: 'Donate',
  data() {
    return {
      predefinedAmounts: [25, 50, 100, 250],
      selectedAmount: null,
      customAmount: '',
      paypalLoaded: false,
      paypalButtons: null,
      isProcessing: false
    }
  },
  computed: {
    donationAmount() {
      return this.selectedAmount || parseFloat(this.customAmount) || 0;
    }
  },
  watch: {
    donationAmount() {
      if (this.paypalLoaded && this.donationAmount > 0) {
        this.reinitializePayPal();
      }
    }
  },
  mounted() {
    AOS.init({
      duration: 1000,
      once: true,
    });
    this.loadPayPalScript();
  },
  methods: {
    selectAmount(amount) {
      this.selectedAmount = amount;
      this.customAmount = '';
    },

    handleCustomAmount() {
      this.selectedAmount = null;
      const value = parseFloat(this.customAmount);
      if (value && value < 1) {
        this.customAmount = '1';
      }
    },

    loadPayPalScript() {
      if (window.paypal) {
        this.paypalLoaded = true;
        this.initPayPal();
        return;
      }

      const script = document.createElement('script');
     
      script.src = 'https://www.paypal.com/sdk/js?client-id=ASkQalppUc7R9VNQSuUl5BgcDHTyMwDDpLotyx-DlAWTCT07NYMgI5Eus50NkmjO7M9vmlqgh5fBdTHO&currency=USD&intent=capture&disable-funding=credit,card';
      script.onload = () => {
        this.paypalLoaded = true;
        this.initPayPal();
      };
      script.onerror = () => {
        console.error('Failed to load PayPal SDK');
        alert('Failed to load PayPal. Please refresh the page and try again.');
      };
      document.head.appendChild(script);
    },

    reinitializePayPal() {
      if (this.paypalButtons) {
        this.paypalButtons.close();
      }
      const container = document.getElementById('paypal-button-container');
      if (container) {
        container.innerHTML = '';
        this.initPayPal();
      }
    },

    initPayPal() {
      if (!window.paypal) return;

      this.paypalButtons = window.paypal.Buttons({
        style: {
          layout: 'vertical',
          color: 'gold',
          shape: 'rect',
          label: 'donate',
          height: 50
        },

        createOrder: (data, actions) => {
          const amount = this.donationAmount;
          if (amount < 1) {
            this.showNotification('Please select or enter a donation amount of at least $1', 'error');
            return Promise.reject(new Error('Invalid amount'));
          }

          this.isProcessing = true;
          return actions.order.create({
            purchase_units: [{
              amount: {
                value: amount.toFixed(2),
                currency_code: 'USD'
              },
              description: `Donation to Rural Agroecology Network - $${amount.toFixed(2)}`
            }],
            application_context: {
              shipping_preference: 'NO_SHIPPING'
            }
          });
        },

        onApprove: (data, actions) => {
          return actions.order.capture().then((details) => {
            this.isProcessing = false;
            const donorName = details.payer.name.given_name || 'Anonymous';
            this.showNotification(`Thank you for your generous donation, ${donorName}! Your support makes a difference.`, 'success');
            this.handleSuccessfulDonation(details);
            this.resetForm();
          }).catch((error) => {
            this.isProcessing = false;
            console.error('Payment capture error:', error);
            this.showNotification('Payment processing failed. Please try again.', 'error');
          });
        },

        onCancel: (data) => {
          this.isProcessing = false;
          this.showNotification('Payment was cancelled. You can try again anytime.', 'info');
        },

        onError: (err) => {
          this.isProcessing = false;
          console.error('PayPal error:', err);
          this.showNotification('An error occurred during the donation process. Please try again.', 'error');
        }
      });

      this.paypalButtons.render('#paypal-button-container').catch((error) => {
        console.error('PayPal render error:', error);
        this.showNotification('Failed to load payment options. Please refresh the page.', 'error');
      });
    },

    showNotification(message, type = 'info') {
      // Simple notification - you can replace with a toast library
      const alertClass = type === 'error' ? 'alert' : type === 'success' ? 'confirm' : 'info';
      if (type === 'error') {
        alert(`❌ ${message}`);
      } else if (type === 'success') {
        alert(`✅ ${message}`);
      } else {
        alert(`ℹ️ ${message}`);
      }
    },

    resetForm() {
      this.selectedAmount = null;
      this.customAmount = '';
    },

    handleSuccessfulDonation(details) {
      // Send donation details to your Laravel backend
      const donationData = {
        transaction_id: details.id,
        amount: details.purchase_units[0].amount.value,
        currency: details.purchase_units[0].amount.currency_code,
        donor_name: details.payer.name.given_name + ' ' + details.payer.name.surname,
        donor_email: details.payer.email_address,
        status: details.status,
        created_at: new Date().toISOString()
      };

      console.log('Donation successful:', donationData);

      // TODO: Implement API call to save donation
      // this.saveDonationToBackend(donationData);
    },

    // Uncomment and implement when ready to save to backend
    // async saveDonationToBackend(donationData) {
    //   try {
    //     const response = await fetch('/api/donations', {
    //       method: 'POST',
    //       headers: {
    //         'Content-Type': 'application/json',
    //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    //       },
    //       body: JSON.stringify(donationData)
    //     });
    //
    //     if (!response.ok) {
    //       throw new Error('Failed to save donation');
    //     }
    //
    //     console.log('Donation saved to database');
    //   } catch (error) {
    //     console.error('Error saving donation:', error);
    //   }
    // }
  }
}
</script>

<style scoped>
.btn-amount.selected {
  background-color: #22c55e !important;
  color: white !important;
  border-color: #22c55e !important;
  box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
}

.donate-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
  padding-top: 100px;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

.security-info {
  opacity: 0.8;
}

@media (max-width: 768px) {
  .donate-page {
    padding-top: 120px;
  }

  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }

  .bg-white {
    padding: 1.5rem;
  }

  .text-5xl {
    font-size: 2.5rem;
  }

  .grid {
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .grid-cols-2 {
    grid-template-columns: 1fr;
  }

  .md\:grid-cols-4 {
    grid-template-columns: repeat(2, 1fr);
  }
}
</style>
