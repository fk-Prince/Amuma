import BaseService from '~/api/BaseService';

class SubscriptionService extends BaseService {
    private static instance: SubscriptionService;

    public static getInstance(): SubscriptionService {
        if (!SubscriptionService.instance) {
            SubscriptionService.instance = new SubscriptionService();
        }
        return SubscriptionService.instance;
    }


    async create(payload: object): Promise<any> {
        return await this.request(this.resource, 'POST', payload);
    }

    async chargeCard(payload: any) {
        const res = await subscriptionService.create({
            token_id: payload.token_id,
            authentication_id: payload.authentication_id,
            plan_code: payload.plan_code,
            payment_method: payload.payment_method,
            billing_interval: payload.billing_interval,
            branch_name: payload.branch_name,
            branch_address: payload.branch_address,
        });
        return res;
    }

    async retrieveSubscriptionInfo(payload: any) {
        return await this.request(this.resource + '/detail', 'GET', payload);
    }

    async renew(payload: object) {
        return await this.request(this.resource + '/renew', 'POST', payload);
    }

    private get resource() {
        const config = useRuntimeConfig()
        return `${config.public.backendApi}/api/subscription`
    }
}

export const subscriptionService = SubscriptionService.getInstance();
