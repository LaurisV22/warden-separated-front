import { Badge } from '@/components/ui/badge';
import { Fragment } from 'react';
import type { OwnershipTreeNodeProps } from '@/types';

export function OwnershipTreeNode({ entity, isRoot = false, rootName }: OwnershipTreeNodeProps) {
    const displayName = isRoot && rootName ? rootName : entity.name;

    return (
        <div className="flex flex-col items-center gap-4">
            <div
                className={`rounded-lg border bg-white px-6 py-4 text-center shadow-sm ${
                    isRoot ? 'min-w-[200px]' : 'min-w-[180px]'
                }`}
            >
                <div className="font-medium">{displayName}</div>
                {entity.ownership_percentage !== undefined && (
                    <Badge variant="secondary" className="mt-2">
                        {entity.ownership_percentage}%
                    </Badge>
                )}
            </div>

            {entity.children && entity.children.length > 0 && (
                <>
                    <div className="h-8 w-px bg-gray-300" />
                    <div className="flex items-start gap-8">
                        {entity.children.map((child, index) => (
                            <Fragment key={index}>
                                {index > 0 && <div className="h-px w-8 self-start bg-gray-300" style={{ marginTop: '44px' }} />}
                                <div className="relative">
                                    {entity.children!.length > 1 && (
                                        <div
                                            className="absolute left-1/2 top-0 h-px bg-gray-300"
                                            style={{
                                                width: index === 0 ? '50%' : index === entity.children!.length - 1 ? '50%' : '100%',
                                                left: index === 0 ? '50%' : index === entity.children!.length - 1 ? '0' : '0',
                                            }}
                                        />
                                    )}
                                    <div className="h-8 w-px bg-gray-300" style={{ marginLeft: 'calc(50% - 0.5px)' }} />
                                    <OwnershipTreeNode entity={child} rootName={rootName} />
                                </div>
                            </Fragment>
                        ))}
                    </div>
                </>
            )}
        </div>
    );
}
