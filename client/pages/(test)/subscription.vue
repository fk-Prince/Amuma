<template>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-lg rounded-xl">
        <h2 class="text-xl font-bold text-center mb-6">
            Select Payment Method
        </h2>

        <div class="flex justify-center gap-6 mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input
                    type="radio"
                    value="gcash"
                    v-model="paymentMethod"
                    @change="onChange"
                />
                <span class="text-blue-600 font-semibold">GCash</span>
            </label>

            <label class="flex items-center gap-2 cursor-pointer">
                <input
                    type="radio"
                    value="card"
                    v-model="paymentMethod"
                    @change="onChange"
                />
                <span class="text-gray-800 font-semibold">Credit Card</span>
            </label>
        </div>

        <form
            v-if="paymentMethod === 'card'"
            class="space-y-4"
            @submit.prevent="submitCard"
        >
            <h3 class="text-lg font-semibold text-center">
                Secure Card Payment
            </h3>

            <div>
                <label class="text-sm font-medium">Card Number</label>
                <input
                    v-model="card.number"
                    class="w-full mt-1 p-2 border rounded-lg"
                    placeholder="1234 5678 9012 3456"
                    autocomplete="cc-number"
                />
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="text-sm font-medium">MM</label>
                    <input
                        v-model="card.expMonth"
                        class="w-full mt-1 p-2 border rounded-lg"
                        placeholder="MM"
                        autocomplete="cc-exp-month"
                    />
                </div>

                <div>
                    <label class="text-sm font-medium">YY</label>
                    <input
                        v-model="card.expYear"
                        class="w-full mt-1 p-2 border rounded-lg"
                        placeholder="YY"
                        autocomplete="cc-exp-year"
                    />
                </div>

                <div>
                    <label class="text-sm font-medium">CVC</label>
                    <input
                        v-model="card.cvc"
                        class="w-full mt-1 p-2 border rounded-lg"
                        placeholder="CVC"
                        autocomplete="cc-csc"
                    />
                </div>
            </div>

            <button
                type="submit"
                class="w-full bg-gray-900 text-white py-2 rounded-lg hover:bg-black transition"
            >
                Pay Now
            </button>
        </form>
    </div>
</template>

<script setup>
import { subscriptionService } from "@/api/SubscriptionService";
import { useRouter } from "vue-router";

const router = useRouter();
const config = useRuntimeConfig();

const paymentMethod = ref("");
const data = ref(null);
const closeModal = ref(null);

let cardData = null;

const card = reactive({
    number: "4000000000002503",
    expMonth: "04",
    expYear: "29",
    cvc: "123",
});

const onChange = () => {
    if (paymentMethod.value === "gcash") {
        payGCash();
    }
};

const payGCash = async () => {
    try {
        const res = await subscriptionService.create({
            plan_code: "C",
            payment_method: "GCASH",
            billing_interval: "yearly",
            branch_name: "AZXC",
            branch_address: "roxas",
        });

        const url = res?.invoice_url;
        if (!url) return;

        const { handle3DS } = use3DS();

        const { closeModal, onComplete } = handle3DS(url, "GCash Payment");

        onComplete(() => {
            console.log("GCash flow started");
        });
    } catch (err) {
        console.error(err);
    }
};

watch(data, (newValue) => {
    if (newValue !== null && closeModal.value) {
        closeModal.value();
        router.push("/callback");
    }
});

const submitCard = async () => {
    window.Xendit.setPublishableKey(config.public.xenditPublicKey);

    const subData = {
        plan_code: "C",
        payment_method: "CREDIT-CARD",
        billing_interval: "monthly",
        branch_name: "AZXC",
        branch_address: "roxas",
    };

    const res = await subscriptionService.retrieveSubscriptionInfo(subData);
    if (!res.status) return;

    cardData = {
        amount: Number(res.total_amount),
        card_number: card.number.replace(/\s/g, ""),
        card_exp_month: String(card.expMonth),
        card_exp_year: String(
            Math.floor(new Date().getFullYear() / 100) * 100 +
                Number(card.expYear),
        ),
        card_cvc: card.cvc,
        card_holder_first_name: res.user.first_name,
        card_holder_last_name: res.user.last_name,
        card_holder_email: res.user.email,
    };

    window.Xendit.card.createToken(
        {
            ...cardData,
            is_multiple_use: false,
            should_authenticate: true,
        },
        async (err, token) => {
            if (err) return console.error(err);

            window.Xendit.card.createAuthentication(
                {
                    token_id: token.id,
                    amount: cardData.amount,
                },
                async (err, auth) => {
                    if (err) return console.error(err);

                    const executePayment = async () => {
                        const res = await subscriptionService.create({
                            token_id: token.id,
                            authentication_id: auth.id,
                            plan_code: "C",
                            payment_method: "CREDIT-CARD",
                            billing_interval: "monthly",
                            branch_name: "AZXC",
                            branch_address: "roxas",
                        });

                        data.value = res;
                    };

                    if (
                        auth.status === "IN_REVIEW" &&
                        auth.payer_authentication_url
                    ) {
                        const { closeModal: close, onComplete } = handle3DS(
                            auth.payer_authentication_url,
                        );

                        closeModal.value = close;

                        onComplete(executePayment);
                        return;
                    }

                    if (auth.status === "VERIFIED") {
                        await executePayment();
                    }
                },
            );
        },
    );
};

const { handle3DS } = use3DS();
</script>
