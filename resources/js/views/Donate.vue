<template>
  <div class="donate-page">
    <div class="container mx-auto px-6 py-16 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
          <h1 class="text-5xl font-bold mb-4 text-green-700">Support Our Mission</h1>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Your donation helps us promote sustainable agroecology practices and build stronger farming communities across rural areas.
          </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-10 mb-10">
          <div class="donation-amounts mb-8">
            <h3 class="text-2xl font-semibold mb-6 text-center text-gray-800">Choose an amount:</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
              <button
                v-for="amount in predefinedAmounts"
                :key="amount"
                @click="selectAmount(amount)"
                :class="['btn-amount', selectedAmount === amount ? 'selected' : '']"
                class="bg-green-100 hover:bg-green-200 border-2 border-green-300 rounded-xl py-4 px-6 font-bold text-lg transition-all duration-300 transform hover:scale-105"
              >
                ${{ amount }}
              </button>
            </div>

            <div class="custom-amount">
              <label class="block text-lg font-medium text-gray-700 mb-3">Custom Amount:</label>
              <input
                v-model="customAmount"
                type="number"
                min="1"
                step="0.01"
                placeholder="Enter amount (minimum $1)"
                class="w-full px-6 py-4 text-lg border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                @input="handleCustomAmount"
              >
            </div>
          </div>

          <div class="selected-amount mb-6" v-if="donationAmount > 0">
            <div class="text-center p-4 bg-green-50 rounded-xl border border-green-200">
              <p class="text-lg text-gray-700">Selected Amount: <span class="font-bold text-green-700 text-xl">${{ donationAmount.toFixed(2) }}</span></p>
            </div>
          </div>

          <div class="paypal-container">
            <div v-if="!paypalLoaded" class="text-center py-8">
              <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-green-500"></div>
              <p class="mt-2 text-gray-600">Loading PayPal...</p>
            </div>
            <div id="paypal-button-container" class="max-w-md mx-auto"></div>
          </div>
        </div>

        <div class="impact-section bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-8 shadow-lg">
          <h3 class="text-2xl font-bold mb-6 text-center text-green-800">Your Impact</h3>
          <div class="grid md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
              <div class="text-3xl font-bold text-green-600 mb-2">$25</div>
              <p class="text-gray-700">Provides seeds for a small farm</p>
            </div>
            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
              <div class="text-3xl font-bold text-green-600 mb-2">$50</div>
              <p class="text-gray-700">Funds training for one farmer</p>
            </div>
            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
              <div class="text-3xl font-bold text-green-600 mb-2">$100</div>
              <p class="text-gray-700">Supports a community garden</p>
            </div>
          </div>
        </div>

        <div class="security-info mt-8 text-center">
          <div class="flex items-center justify-center space-x-2 text-gray-600">
            <i class="fas fa-lock"></i>
            <span>Secure donation powered by PayPal</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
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
