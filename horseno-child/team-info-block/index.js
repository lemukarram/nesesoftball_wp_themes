import { registerBlockType } from '@wordpress/blocks';
import { MediaUpload, RichText } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';

registerBlockType('custom/team-info', {
    title: 'Team Info',
    icon: 'groups',
    category: 'widgets',
    attributes: {
        teamLogo: {
            type: 'string',
            default: ''
        },
        teamName: {
            type: 'string',
            default: ''
        },
        teamDescription: {
            type: 'string',
            default: ''
        }
    },
    edit: ({ attributes, setAttributes }) => {
        const { teamLogo, teamName, teamDescription } = attributes;

        return (
            <div className="team-info-block" style={{ border: '1px solid #ccc', padding: '15px', borderRadius: '5px' }}>
                <MediaUpload
                    onSelect={(media) => setAttributes({ teamLogo: media.url })}
                    allowedTypes={['image']}
                    value={teamLogo}
                    render={({ open }) => (
                        <Button onClick={open} isSecondary>
                            {teamLogo ? <img src={teamLogo} alt="Team Logo" style={{ maxWidth: '100px', marginBottom: '10px' }} /> : 'Upload Team Logo'}
                        </Button>
                    )}
                />

                <RichText
                    tagName="h3"
                    placeholder="Team Name"
                    value={teamName}
                    onChange={(value) => setAttributes({ teamName: value })}
                />

                <RichText
                    tagName="p"
                    placeholder="Team Description (optional)"
                    value={teamDescription}
                    onChange={(value) => setAttributes({ teamDescription: value })}
                />
            </div>
        );
    },
    save: ({ attributes }) => {
        const { teamLogo, teamName, teamDescription } = attributes;

        return (
            <div className="team-info-block">
                {teamLogo && <img src={teamLogo} alt={teamName} style={{ maxWidth: '100px', marginBottom: '10px' }} />}
                {teamName && <h3>{teamName}</h3>}
                {teamDescription && <p>{teamDescription}</p>}
            </div>
        );
    }
});