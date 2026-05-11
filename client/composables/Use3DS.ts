export const use3DS = () => {
    const handle3DS = (url: string, title: string = "3DS Authentication") => {
        const overlay = document.createElement("div");
        overlay.style.cssText = `
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        `;

        const modal = document.createElement("div");
        modal.style.cssText = `
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            width: 500px;
            height: 620px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        `;

        const header = document.createElement("div");
        header.style.cssText = `
            padding: 12px 16px;
            background: #f9f9f9;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        `;
        header.innerHTML = `<span>🔒 ${title}</span>`;

        const iframe = document.createElement("iframe");
        iframe.src = url;
        iframe.style.cssText = `flex: 1; border: none; width: 100%;`;

        modal.appendChild(header);
        modal.appendChild(iframe);
        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        let closed = false;
        const closeModal = () => {
            if (!closed && document.body.contains(overlay)) {
                closed = true;
                document.body.removeChild(overlay);
            }
        };

        let completionCallback: (() => void) | null = null;
        const onComplete = (cb: () => void) => {
            completionCallback = cb;
        };

        iframe.addEventListener("load", () => {
            try {
                const iframeUrl = iframe.contentWindow?.location.href;
                console.log("iframe landed on:", iframeUrl);
                if (completionCallback) {
                    completionCallback();
                }
            } catch {
                console.log("still on Xendit domain, waiting for OTP...");
            }
        });

        return { closeModal, onComplete };
    };

    return { handle3DS };
};