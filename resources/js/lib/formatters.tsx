import React from 'react';

export function formatCurrency(amount: string | number, currency: string): string {
    return `${parseFloat(String(amount)).toLocaleString()} ${currency}`;
}

export function formatTransactionAmount(
    amount: string | number,
    type: string,
    currency: string,
): React.JSX.Element {
    const sign = type === 'incoming' ? '+' : '-';
    const className = type === 'incoming' ? 'text-success-600' : 'text-error-600';

    return (
        <div className={className}>
            {sign}{parseFloat(String(amount)).toLocaleString()} {currency}
        </div>
    );
}

export function formatCryptoAddress(address: string): string {
    return `${address.slice(0, 6)}...${address.slice(-4)}`;
}

export function formatTransactionHash(hash: string): string {
    return `${hash.slice(0, 10)}...${hash.slice(-8)}`;
}
