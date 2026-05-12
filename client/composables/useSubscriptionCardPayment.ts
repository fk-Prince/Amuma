import { subscriptionService } from "@/api/SubscriptionService";
const { handle3DS } = use3DS();

type CardData = {
    amount: number;
    card_number: string;
    card_exp_month: string;
    card_exp_year: string;
    card_cvc: string;
    card_holder_first_name: string;
    card_holder_last_name: string;
    card_holder_email: string;
};

export function subscriptionPayment(cardData: CardData, closeModal: any) {

    const xenditInit = () => {
        window.Xendit.card.createToken(
            {
                ...cardData,
                is_multiple_use: false,
                should_authenticate: true,
            },
            async (err: any, token: any) => {
                if (err) {
                    console.error("Tokenization failed:", err);
                    return;
                }

                window.Xendit.card.createAuthentication(
                    {
                        token_id: token.id,
                        amount: cardData.amount,
                    },
                    async (err: any, auth: any) => {
                        if (err) {
                            console.error("Authentication failed:", err);
                            return;
                        }

                        if (
                            auth.status === "IN_REVIEW" &&
                            auth.payer_authentication_url
                        ) {
                            const { closeModal: close, onComplete } = handle3DS(
                                auth.payer_authentication_url,
                            );

                            closeModal.value = close;

                            onComplete(async () => {
                                try {
                                    const res = await subscriptionService.create({
                                        token_id: token.id,
                                        authentication_id: auth.id,
                                        plan_code: "A",
                                        payment_method: "CREDIT-CARD",
                                        billing_interval: "monthly",
                                        branch_name: "AZXC",
                                        branch_address: "roxas",
                                    });
                                    console.log("done ", res);
                                } catch (e: any) {
                                    console.error(" failed ", e.message);
                                }
                            });

                            return;
                        }

                        if (auth.status === "VERIFIED") {
                            const res = await subscriptionService.renew({
                                token_id: token.id,
                                authentication_id: auth.id,
                                plan_code: "A",
                                payment_method: "CREDIT-CARD",
                                billing_interval: "monthly",
                                branch_name: "AZXC",
                                branch_address: "roxas",
                            });

                            console.log(res);
                        }
                    },
                );
            },
        );
    }
}