import { subscriptionService } from "@/api/SubscriptionService";

export const useXenditCard = () => {
    const config = useRuntimeConfig();
    const { handle3DS } = use3DS();

    const data = ref<any>(null);

    const init = () => {
        window.Xendit.setPublishableKey(config.public.xenditPublicKey);
    };

    const createToken = (cardData: any) => {
        return new Promise<any>((resolve, reject) => {
            window.Xendit.card.createToken(
                {
                    ...cardData,
                    is_multiple_use: false,
                    should_authenticate: true,
                },
                (err: any, token: any) => {
                    if (err) return reject(err);
                    resolve(token);
                },
            );
        });
    };

    const createAuth = (tokenId: string, amount: number) => {
        return new Promise<any>((resolve, reject) => {
            window.Xendit.card.createAuthentication(
                { token_id: tokenId, amount },
                (err: any, auth: any) => {
                    if (err) return reject(err);
                    resolve(auth);
                },
            );
        });
    };

    const payCard = async (cardData: any, subscriptionData: any) => {
        init();

        try {
            const token = await createToken(cardData);
            const auth = await createAuth(token.id, cardData.amount);

            const executePayment = async () => {
                const res = await subscriptionService.renew({
                    ...subscriptionData,
                    token_id: token.id,
                    authentication_id: auth.id,
                });

                data.value = res;
                return res;
            };


            if (
                auth.status === "IN_REVIEW" &&
                auth.payer_authentication_url
            ) {
                const { closeModal, onComplete } = handle3DS(
                    auth.payer_authentication_url,
                );

                onComplete(async () => {
                    const res = await executePayment();
                    closeModal();
                    return res;
                });

                return;
            }

            return await executePayment();
        } catch (err) {
            console.error("Payment error:", err);
            throw err;
        }
    };

    return {
        payCard,
        data,
    };
};