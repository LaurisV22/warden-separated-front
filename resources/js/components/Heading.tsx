import React from 'react';

export default function Heading({
    title,
    description,
    metadataItems,
}: {
    title: string;
    description?: string;
    metadataItems?: (string | React.ReactNode)[];
}) {
    return (
        <div className="mb-4 space-y-2 lg:mb-8">
            <h1 className="text-2xl font-bold tracking-tight lg:text-[28px]">{title}</h1>
            {description && <p className="text-sm text-muted-foreground lg:text-base">{description}</p>}

            {metadataItems && metadataItems.length > 0 && (
                <div className="text-muted-foreground flex flex-wrap items-center text-sm lg:text-base">
                    {metadataItems.map((item, index) => (
                        <React.Fragment key={index}>
                            {index > 0 && <div className="pointer-events-none flex w-5 items-center justify-center">·</div>}
                            {item}
                        </React.Fragment>
                    ))}
                </div>
            )}
        </div>
    );
}
