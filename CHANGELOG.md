# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-01-18

### Added

- Initial release
- **Slack Integration**
  - Webhook messaging
  - Bot API messaging
  - Attachments and blocks support
  - Channel listing and info

- **WhatsApp Integration (Meta Cloud API)**
  - Text messaging
  - Template messages
  - Media messages (image, document, audio, video)
  - Location messages
  - Interactive buttons
  - Mark as read

- **Telegram Integration**
  - Bot API messaging
  - Inline keyboards
  - Reply keyboards
  - Media messages (photo, document, audio, video, voice)
  - Location and contact messages
  - Polls
  - Message editing and deletion
  - Callback query handling

- **ElevenLabs Integration**
  - Text-to-speech
  - Voice selection
  - Model selection
  - Voice settings (stability, similarity boost, style)
  - Save to file
  - Streaming support
  - Voice listing

- **OpenAI Integration**
  - Chat completions (GPT-4, GPT-3.5)
  - Text-to-speech (TTS)
  - Speech-to-text (Whisper)
  - Image generation (DALL-E)
  - Embeddings
  - Content moderation
  - System prompts
  - Temperature and max tokens control

### Core Features

- Unified Response object
- Fluent interface with method chaining
- Laravel service provider with auto-discovery
- Configuration file for all channels
- Exception handling (ApiException, ConfigurationException, ChannelNotFoundException)
- Shared HTTP client with retry support
