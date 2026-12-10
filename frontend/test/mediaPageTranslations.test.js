import assert from 'node:assert/strict'
import test from 'node:test'
import { translations } from '../src/i18n/translations.js'

const mediaPageKeys = [
  'Photo Gallery', 'Magazines', 'Songs by Grade', 'Dhamma School Songs',
  'Loading media', 'Unable to load media', 'Media unavailable', 'No albums yet',
  'No magazines yet', 'No songs yet', 'No classes yet', 'No Dhamma School songs yet',
  'Back to albums', 'Open photo', 'Close viewer', 'Previous photo', 'Next photo',
  'Read magazine', 'Download PDF', 'PDF preview unavailable', 'Choose a class',
  'Select class', 'Audio unavailable', 'Listen', 'Try again',
]

test('media page labels have non-empty English and Burmese translations', () => {
  for (const language of ['en', 'my']) {
    for (const key of mediaPageKeys) {
      assert.equal(typeof translations[language][key], 'string', `${language}.${key} must be a string`)
      assert.ok(translations[language][key].trim(), `${language}.${key} must not be empty`)
    }
  }
})
